<?php

namespace App\Http\Controllers;

use App\Enums\TransactionStatus;
use App\Models\Consultation;
use App\Models\SystemSetting;
use App\Models\Transaction;
use App\Models\VendorAvailability;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class VendorConsultationController extends Controller
{
    public function index()
    {
        Consultation::expireOverdue();

        $vendor = auth()->user()->vendorProfile;
        $consultations = Consultation::where('vendor_profile_id', $vendor->id)
            ->with(['user', 'package', 'transaction'])
            ->latest()
            ->get();

        $bookedDates = $vendor->availabilities()
            ->where('status', 'booked')
            ->pluck('date')
            ->map(fn ($d) => $d->format('Y-m-d'))
            ->all();

        return view('vendor.consultations.index', compact('vendor', 'consultations', 'bookedDates'));
    }

    public function show(Consultation $consultation)
    {
        Consultation::expireOverdue();
        $consultation->refresh();

        Gate::authorize('manageAsVendor', $consultation);

        $consultation->load([
            'user',
            'package.costBreakdowns',
            'messages.sender',
            'transaction.quotes.items',
            'transaction.paymentSchedules.payments',
        ]);

        $vendor = auth()->user()->vendorProfile;
        $hasDateConflict = $vendor->availabilities()
            ->whereDate('date', $consultation->event_date)
            ->where('status', 'booked')
            ->exists();

        return view('vendor.consultations.show', compact('consultation', 'hasDateConflict'));
    }

    public function accept(Request $request, Consultation $consultation)
    {
        Consultation::expireOverdue();
        $consultation->refresh();

        Gate::authorize('manageAsVendor', $consultation);

        if ($consultation->status !== 'pending') {
            return back()->with('error', 'Konsultasi ini tidak lagi berstatus pending.');
        }

        $validated = $request->validate([
            'media_type' => 'required|in:chat,meeting',
            'meeting_date' => 'required_if:media_type,meeting|nullable|date',
            'meeting_time' => 'required_if:media_type,meeting|nullable|string|max:20',
            'meeting_location' => 'required_if:media_type,meeting|nullable|string|max:255',
        ]);

        $vendor = auth()->user()->vendorProfile;
        VendorAvailability::expireHeld();
        $hasDateConflict = $vendor->availabilities()
            ->whereDate('date', $consultation->event_date)
            ->whereIn('status', ['booked', 'blocked'])
            ->exists();

        $heldDays = (int) SystemSetting::getValue('held_expiry_days', 7);

        DB::transaction(function () use ($consultation, $validated, $vendor, $hasDateConflict, $heldDays) {
            $consultation->update([
                'status' => 'accepted',
                'media_type' => $validated['media_type'],
                'meeting_date' => $validated['media_type'] === 'meeting' ? $validated['meeting_date'] : null,
                'meeting_time' => $validated['media_type'] === 'meeting' ? $validated['meeting_time'] : null,
                'meeting_location' => $validated['media_type'] === 'meeting' ? $validated['meeting_location'] : null,
                'responded_at' => now(),
            ]);

            $transaction = $consultation->transaction;
            if (!$transaction) {
                $transaction = Transaction::create([
                    'transaction_code' => Transaction::generateCode(),
                    'consultation_id' => $consultation->id,
                    'user_id' => $consultation->user_id,
                    'vendor_profile_id' => $consultation->vendor_profile_id,
                    'package_id' => $consultation->package_id,
                    'event_date' => $consultation->event_date,
                    'status' => TransactionStatus::PENDING_QUOTE,
                    'total_amount' => $consultation->package?->base_price ?? 0,
                ]);
            }

            if (!$hasDateConflict) {
                $existingHeld = $vendor->availabilities()
                    ->whereDate('date', $consultation->event_date)
                    ->first();

                if (!$existingHeld) {
                    VendorAvailability::create([
                        'vendor_profile_id' => $vendor->id,
                        'date' => $consultation->event_date->toDateString(),
                        'status' => 'held',
                        'transaction_id' => $transaction->id,
                        'notes' => "Held konsultasi {$transaction->transaction_code}",
                        'expires_at' => now()->addDays($heldDays),
                    ]);
                }
            }

            NotificationService::send(
                $consultation->user_id,
                'consultation_accepted',
                'Konsultasi Disetujui Vendor',
                "{$vendor->brand_name} menerima pengajuan konsultasi Anda untuk tanggal {$consultation->event_date->format('d M Y')}.",
                route('pelanggan.konsultasi.show', $consultation)
            );
        });

        $redirect = redirect()->route('vendor.consultations.show', $consultation)
            ->with('success', 'Konsultasi diterima. Anda sekarang dapat berdiskusi dan mengirim rincian biaya.');

        if ($hasDateConflict) {
            $redirect->with('warning', "Peringatan bentrok tanggal: Tanggal {$consultation->event_date->format('d M Y')} sudah memiliki pesanan terkonfirmasi lain.");
        }

        return $redirect;
    }

    public function reject(Request $request, Consultation $consultation)
    {
        Consultation::expireOverdue();
        $consultation->refresh();

        Gate::authorize('manageAsVendor', $consultation);

        if ($consultation->status !== 'pending') {
            return back()->with('error', 'Konsultasi ini tidak lagi berstatus pending.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $consultation->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'responded_at' => now(),
        ]);

        NotificationService::send(
            $consultation->user_id,
            'consultation_rejected',
            'Konsultasi Ditolak Vendor',
            "{$consultation->vendorProfile->brand_name} menolak pengajuan konsultasi: {$validated['rejection_reason']}",
            route('pelanggan.konsultasi.show', $consultation)
        );

        return redirect()->route('vendor.consultations.index')
            ->with('success', 'Konsultasi ditolak dengan alasan yang diberikan.');
    }

    public function sendMessage(Request $request, Consultation $consultation)
    {
        Gate::authorize('manageAsVendor', $consultation);

        if (in_array($consultation->status, ['rejected', 'expired', 'cancelled'], true)) {
            return back()->with('error', 'Chat tidak tersedia untuk konsultasi ini.');
        }

        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $consultation->messages()->create([
            'sender_id' => auth()->id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Pesan terkirim.');
    }
}
