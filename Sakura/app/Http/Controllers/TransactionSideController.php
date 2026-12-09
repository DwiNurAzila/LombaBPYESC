<?php

namespace App\Http\Controllers;

use App\Enums\TransactionStatus;
use App\Models\Cancellation;
use App\Models\Documentation;
use App\Models\OrderSchedule;
use App\Models\Refund;
use App\Models\RescheduleRequest;
use App\Models\Review;
use App\Models\ReviewReport;
use App\Models\Transaction;
use App\Models\VendorAvailability;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TransactionSideController extends Controller
{
    public function cancelAfterDp(Request $request, Transaction $transaction)
    {
        $user = auth()->user();
        $isCustomer = $user->isPelanggan() && $transaction->user_id === $user->id;
        $isVendor = $user->isVendor() && ($user->freshVendorProfile()?->id === $transaction->vendor_profile_id);

        if (!$isCustomer && !$isVendor) {
            abort(403);
        }

        if (in_array($transaction->status, [TransactionStatus::COMPLETED, TransactionStatus::CANCELLED, TransactionStatus::EXPIRED], true)) {
            return back()->with('error', 'Transaksi ini tidak dapat dibatalkan.');
        }

        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $paidTotal = (int) $transaction->payments()->where('status', 'accepted')->sum('amount');
        $refundAmount = 0;

        if ($paidTotal > 0) {
            if ($isVendor) {
                $refundAmount = $paidTotal;
            } else {
                $daysBefore = max(0, now()->startOfDay()->diffInDays($transaction->event_date->startOfDay(), false));
                $quote = $transaction->quotes()->where('status', 'approved')->with('cancellationRules')->first();
                $matchedRule = $quote?->cancellationRules
                    ?->sortByDesc('days_before_event')
                    ->first(fn ($rule) => $daysBefore >= $rule->days_before_event);

                $refundPct = $matchedRule ? $matchedRule->customer_refund_percentage : ($daysBefore > 60 ? 50 : 0);
                $refundAmount = (int) round($paidTotal * ($refundPct / 100));
            }
        }

        DB::transaction(function () use ($transaction, $user, $isVendor, $validated, $refundAmount) {
            $oldStatus = $transaction->status->value;

            $cancellation = Cancellation::create([
                'transaction_id' => $transaction->id,
                'requested_by' => $user->id,
                'cancelled_by_role' => $isVendor ? 'vendor' : 'pelanggan',
                'reason' => $validated['reason'],
                'refund_amount' => $refundAmount,
                'status' => $refundAmount > 0 ? 'refund_pending' : 'completed',
            ]);

            if ($refundAmount > 0) {
                Refund::create([
                    'cancellation_id' => $cancellation->id,
                    'transaction_id' => $transaction->id,
                    'amount' => $refundAmount,
                    'status' => 'pending_transfer',
                ]);
            }

            $transaction->update([
                'status' => TransactionStatus::CANCELLED,
                'cancellation_reason' => $validated['reason'],
                'cancelled_at' => now(),
            ]);

            OrderSchedule::where('transaction_id', $transaction->id)->update(['status' => 'cancelled']);
            VendorAvailability::where('transaction_id', $transaction->id)->delete();

            AuditService::log('transaction.cancelled', $transaction, ['status' => $oldStatus], ['status' => 'cancelled', 'refund_amount' => $refundAmount]);

            $targetUserId = $isVendor ? $transaction->user_id : $transaction->vendorProfile->user_id;
            NotificationService::send(
                $targetUserId,
                'transaction_cancelled',
                'Transaksi Dibatalkan',
                "Transaksi {$transaction->transaction_code} dibatalkan. " . ($refundAmount > 0 ? 'Refund sebesar Rp ' . number_format($refundAmount, 0, ',', '.') . ' sedang diproses.' : ''),
                $isVendor ? route('pelanggan.transaksi.show', $transaction) : route('vendor.transactions.show', $transaction)
            );
        });

        return back()->with('success', 'Pembatalan diproses.' . ($refundAmount > 0 ? ' Nominal refund: Rp ' . number_format($refundAmount, 0, ',', '.') : ''));
    }

    public function uploadRefundProof(Request $request, Refund $refund)
    {
        $vendor = auth()->user()->freshVendorProfile();
        if (!$vendor || $refund->transaction->vendor_profile_id !== $vendor->id) {
            abort(403);
        }

        $request->validate([
            'proof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $file = $request->file('proof');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $path = $file->storeAs("refund_proofs/{$refund->transaction_id}", Str::uuid()->toString() . '.' . $ext, 'local');

        $refund->update([
            'proof_path' => $path,
            'status' => 'proof_uploaded',
            'transferred_at' => now(),
        ]);

        NotificationService::send(
            $refund->transaction->user_id,
            'refund_uploaded',
            'Bukti Transfer Refund Diunggah',
            "Vendor mengunggah bukti transfer refund untuk {$refund->transaction->transaction_code}. Mohon konfirmasi penerimaan.",
            route('pelanggan.transaksi.show', $refund->transaction_id)
        );

        return back()->with('success', 'Bukti transfer refund berhasil diunggah.');
    }

    public function confirmRefund(Refund $refund)
    {
        if ($refund->transaction->user_id !== auth()->id()) {
            abort(403);
        }

        DB::transaction(function () use ($refund) {
            $refund->update([
                'status' => 'confirmed',
                'confirmed_at' => now(),
            ]);

            $refund->cancellation->update(['status' => 'completed']);
        });

        return back()->with('success', 'Penerimaan refund telah dikonfirmasi.');
    }

    public function showRefundProof(Refund $refund)
    {
        Gate::authorize('view', $refund->transaction);
        if (!$refund->proof_path || !Storage::disk('local')->exists($refund->proof_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($refund->proof_path);
    }

    public function requestReschedule(Request $request, Transaction $transaction)
    {
        Gate::authorize('actAsCustomer', $transaction);

        if (!in_array($transaction->status, [TransactionStatus::PENDING_PAYMENT, TransactionStatus::SCHEDULED], true)) {
            return back()->with('error', 'Reschedule hanya tersedia untuk pesanan aktif sebelum acara selesai.');
        }

        if ($transaction->rescheduleRequests()->whereIn('status', ['pending', 'approved'])->exists()) {
            return back()->with('error', 'Batas reschedule gratis (1x) sudah digunakan atau masih menunggu persetujuan.');
        }

        $validated = $request->validate([
            'new_event_date' => 'required|date|after:today',
            'reason' => 'required|string|max:500',
        ]);

        $reschedule = RescheduleRequest::create([
            'transaction_id' => $transaction->id,
            'requested_by' => auth()->id(),
            'old_event_date' => $transaction->event_date,
            'new_event_date' => $validated['new_event_date'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        NotificationService::send(
            $transaction->vendorProfile->user_id,
            'reschedule_requested',
            'Permintaan Reschedule Tanggal',
            "Pelanggan mengajukan perubahan tanggal {$transaction->transaction_code} ke {$reschedule->new_event_date->format('d M Y')}.",
            route('vendor.transactions.show', $transaction)
        );

        return back()->with('success', 'Permintaan reschedule dikirim ke vendor.');
    }

    public function respondReschedule(Request $request, RescheduleRequest $reschedule)
    {
        $transaction = $reschedule->transaction;
        Gate::authorize('actAsVendor', $transaction);

        if ($reschedule->status !== 'pending') {
            return back()->with('error', 'Permintaan reschedule ini sudah diproses.');
        }

        $validated = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'vendor_note' => 'nullable|string|max:500',
        ]);

        if ($validated['decision'] === 'approved') {
            $conflict = VendorAvailability::where('vendor_profile_id', $transaction->vendor_profile_id)
                ->whereDate('date', $reschedule->new_event_date)
                ->whereIn('status', ['booked', 'blocked'])
                ->where('transaction_id', '!=', $transaction->id)
                ->exists();

            if ($conflict) {
                return back()->with('error', 'Tanggal baru sudah terisi (booked/blocked). Pilih tolak atau koordinasikan tanggal lain.');
            }
        }

        DB::transaction(function () use ($reschedule, $transaction, $validated) {
            $reschedule->update([
                'status' => $validated['decision'],
                'vendor_note' => $validated['vendor_note'] ?? null,
                'responded_at' => now(),
            ]);

            if ($validated['decision'] === 'approved') {
                $oldDate = $transaction->event_date->toDateString();
                $newDate = $reschedule->new_event_date->toDateString();

                $transaction->update(['event_date' => $newDate]);
                OrderSchedule::where('transaction_id', $transaction->id)->update(['event_date' => $newDate]);

                VendorAvailability::where('transaction_id', $transaction->id)->delete();
                VendorAvailability::setStatusForDate(
                    $transaction->vendor_profile_id,
                    $newDate,
                    [
                        'status' => $transaction->status === TransactionStatus::SCHEDULED ? 'booked' : 'held',
                        'transaction_id' => $transaction->id,
                        'notes' => "Reschedule dari {$oldDate}",
                    ]
                );

                AuditService::log('transaction.rescheduled', $transaction, ['event_date' => $oldDate], ['event_date' => $newDate]);
            }

            NotificationService::send(
                $transaction->user_id,
                'reschedule_responded',
                'Respon Reschedule: ' . strtoupper($validated['decision']),
                "Permintaan reschedule untuk {$transaction->transaction_code} telah {$validated['decision']}.",
                route('pelanggan.transaksi.show', $transaction)
            );
        });

        return back()->with('success', 'Respon reschedule berhasil disimpan.');
    }

    public function uploadCustomerDocumentation(Request $request, Transaction $transaction)
    {
        Gate::authorize('actAsCustomer', $transaction);

        if (!in_array($transaction->status, [TransactionStatus::SCHEDULED, TransactionStatus::EVENT_DONE, TransactionStatus::COMPLETED], true)) {
            return back()->with('error', 'Dokumentasi hanya bisa diunggah pada acara yang sudah terjadwal atau selesai.');
        }

        $validated = $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'caption' => 'nullable|string|max:255',
        ]);

        $path = $request->file('photo')->store("documentations/{$transaction->id}", 'public');

        Documentation::create([
            'transaction_id' => $transaction->id,
            'vendor_profile_id' => $transaction->vendor_profile_id,
            'uploaded_by' => auth()->id(),
            'image_path' => $path,
            'caption' => $validated['caption'] ?? 'Dokumentasi dari pelanggan',
            'taken_at' => now(),
        ]);

        return back()->with('success', 'Foto dokumentasi hari-H berhasil ditambahkan.');
    }

    public function confirmCustomerEventDone(Transaction $transaction)
    {
        Gate::authorize('actAsCustomer', $transaction);

        $schedule = $transaction->orderSchedule;
        if (!$schedule) {
            return back()->with('error', 'Jadwal pesanan belum tersedia.');
        }

        $schedule->update(['customer_confirmed_done_at' => now()]);

        return back()->with('success', 'Anda telah mengonfirmasi acara selesai (konfirmasi 2 arah).');
    }

    public function reportReview(Request $request, Review $review)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        ReviewReport::create([
            'review_id' => $review->id,
            'reported_by' => auth()->id(),
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        NotificationService::notifyAdmins(
            'review_reported',
            'Laporan Ulasan Baru',
            "Ulasan #{$review->id} dilaporkan oleh " . auth()->user()->name,
            route('admin.reviews.reports')
        );

        return back()->with('success', 'Laporan ulasan telah dikirim ke Admin.');
    }
}
