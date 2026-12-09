<?php

namespace App\Http\Controllers;

use App\Enums\TransactionStatus;
use App\Models\Documentation;
use App\Models\Invoice;
use App\Models\OrderSchedule;
use App\Models\Payment;
use App\Models\QuoteCancellationRule;
use App\Models\Review;
use App\Models\SystemSetting;
use App\Models\Transaction;
use App\Models\TransactionQuote;
use App\Models\VendorAvailability;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class VendorTransactionController extends Controller
{
    public function index()
    {
        $vendor = auth()->user()->vendorProfile;
        $transactions = Transaction::where('vendor_profile_id', $vendor->id)
            ->with(['user', 'package', 'latestQuote', 'paymentSchedules'])
            ->latest()
            ->get();

        return view('vendor.transactions.index', compact('vendor', 'transactions'));
    }

    public function show(Transaction $transaction)
    {
        Gate::authorize('actAsVendor', $transaction);

        $transaction->load([
            'user',
            'package.costBreakdowns',
            'consultation',
            'quotes.items',
            'quotes.cancellationRules',
            'paymentSchedules.payments',
            'invoices',
            'contract',
            'cancellations.refund',
            'rescheduleRequests',
            'disputes.evidences',
            'orderSchedule',
            'documentations',
            'review',
        ]);

        return view('vendor.transactions.show', compact('transaction'));
    }

    public function storeQuote(Request $request, Transaction $transaction)
    {
        Gate::authorize('actAsVendor', $transaction);

        if ($transaction->hasApprovedQuote()) {
            abort(403, 'Rincian biaya sudah disetujui pelanggan dan terkunci.');
        }

        $status = $transaction->status;
        if (!in_array($status, [TransactionStatus::PENDING_QUOTE, TransactionStatus::PENDING_CUSTOMER_APPROVAL], true)) {
            return back()->with('error', 'Rincian biaya tidak dapat dikirim pada status transaksi ini.');
        }

        $minDp = (int) SystemSetting::getValue('min_dp_percentage', 20);

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|integer|min:0',
            'dp_percentage' => "required|integer|min:{$minDp}|max:90",
            'retention_percentage' => 'nullable|integer|min:0|max:30',
            'dp_due_date' => 'required|date',
            'final_due_date' => 'required|date|after_or_equal:dp_due_date',
            'retention_due_date' => 'nullable|date|after_or_equal:final_due_date',
            'notes' => 'nullable|string|max:1000',
            'cancellation_rules' => 'nullable|array',
            'cancellation_rules.*.days_before_event' => 'nullable|integer|min:0',
            'cancellation_rules.*.customer_refund_percentage' => 'nullable|integer|min:0|max:100',
            'cancellation_rules.*.description' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($transaction, $validated) {
            $transaction->quotes()
                ->whereIn('status', ['submitted', 'revision_requested'])
                ->update(['status' => 'superseded']);

            $nextVersion = ((int) $transaction->quotes()->max('version')) + 1;

            $totalAmount = 0;
            $preparedItems = [];
            foreach ($validated['items'] as $idx => $item) {
                $qty = (int) $item['quantity'];
                $price = (int) $item['unit_price'];
                $subtotal = $qty * $price;
                $totalAmount += $subtotal;

                $preparedItems[] = [
                    'item_name' => $item['item_name'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'subtotal' => $subtotal,
                    'sort_order' => $idx,
                ];
            }

            $quote = TransactionQuote::create([
                'transaction_id' => $transaction->id,
                'version' => $nextVersion,
                'status' => 'submitted',
                'total_amount' => $totalAmount,
                'dp_percentage' => (int) $validated['dp_percentage'],
                'retention_percentage' => (int) ($validated['retention_percentage'] ?? 0),
                'dp_due_date' => $validated['dp_due_date'],
                'final_due_date' => $validated['final_due_date'],
                'retention_due_date' => $validated['retention_due_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($preparedItems as $itemData) {
                $quote->items()->create($itemData);
            }

            $rules = array_filter($validated['cancellation_rules'] ?? [], fn ($r) => trim((string) ($r['description'] ?? '')) !== '');
            if (empty($rules)) {
                $rules = [
                    ['days_before_event' => 60, 'customer_refund_percentage' => 50, 'description' => 'Pembatalan > 60 hari sebelum hari-H: 50% DP kembali'],
                    ['days_before_event' => 0, 'customer_refund_percentage' => 0, 'description' => 'Pembatalan < 30 hari sebelum hari-H: DP hangus'],
                ];
            }
            foreach ($rules as $rule) {
                QuoteCancellationRule::create([
                    'transaction_quote_id' => $quote->id,
                    'days_before_event' => (int) ($rule['days_before_event'] ?? 0),
                    'customer_refund_percentage' => (int) ($rule['customer_refund_percentage'] ?? 0),
                    'description' => $rule['description'],
                ]);
            }

            $transaction->update([
                'status' => TransactionStatus::PENDING_CUSTOMER_APPROVAL,
                'total_amount' => $totalAmount,
            ]);

            AuditService::log('quote.submitted', $quote, null, ['version' => $nextVersion, 'total_amount' => $totalAmount]);

            NotificationService::send(
                $transaction->user_id,
                'quote_submitted',
                "Rincian Biaya v{$nextVersion} Dikirim",
                "Vendor {$transaction->vendorProfile->brand_name} mengirim rincian biaya v{$nextVersion} untuk {$transaction->transaction_code}.",
                route('pelanggan.transaksi.show', $transaction)
            );
        });

        return redirect()->route('vendor.transactions.show', $transaction)
            ->with('success', 'Rincian biaya berhasil dikirim ke pelanggan.');
    }

    public function confirmPayment(Request $request, Payment $payment)
    {
        $transaction = $payment->transaction;
        Gate::authorize('actAsVendor', $transaction);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'decision' => 'required|in:accepted,rejected',
            'rejection_reason' => 'required_if:decision,rejected|nullable|string|max:500',
        ]);

        DB::transaction(function () use ($payment, $transaction, $validated) {
            $schedule = $payment->schedule;

            if ($validated['decision'] === 'accepted') {
                $payment->update([
                    'status' => 'accepted',
                    'rejection_reason' => null,
                    'confirmed_by' => auth()->id(),
                    'confirmed_at' => now(),
                ]);

                $schedule->update(['status' => 'paid']);
                Invoice::where('payment_schedule_id', $schedule->id)->update(['status' => 'paid']);

                if ($schedule->term_type === 'dp') {
                    $transaction->update(['status' => TransactionStatus::SCHEDULED]);

                    OrderSchedule::updateOrCreate(
                        ['transaction_id' => $transaction->id],
                        [
                            'vendor_profile_id' => $transaction->vendor_profile_id,
                            'event_date' => $transaction->event_date,
                            'status' => 'scheduled',
                        ]
                    );

                    VendorAvailability::setStatusForDate(
                        $transaction->vendor_profile_id,
                        $transaction->event_date->toDateString(),
                        [
                            'status' => 'booked',
                            'transaction_id' => $transaction->id,
                            'notes' => "Pesanan {$transaction->transaction_code}",
                            'expires_at' => null,
                        ]
                    );
                }

                $unpaidCount = $transaction->paymentSchedules()
                    ->where('status', '!=', 'paid')
                    ->count();

                if ($unpaidCount === 0) {
                    $transaction->update([
                        'status' => TransactionStatus::COMPLETED,
                        'completed_at' => now(),
                    ]);

                    OrderSchedule::where('transaction_id', $transaction->id)
                        ->update(['status' => 'completed']);
                }

                AuditService::log('payment.accepted', $payment, ['status' => 'pending'], ['status' => 'accepted', 'schedule' => $schedule->term_name]);

                NotificationService::send(
                    $transaction->user_id,
                    'payment_accepted',
                    'Pembayaran Dikonfirmasi',
                    "Pembayaran {$schedule->term_name} untuk {$transaction->transaction_code} telah diterima vendor.",
                    route('pelanggan.transaksi.show', $transaction)
                );
            } else {
                $payment->update([
                    'status' => 'rejected',
                    'rejection_reason' => $validated['rejection_reason'],
                    'confirmed_by' => auth()->id(),
                    'confirmed_at' => now(),
                ]);

                $schedule->update(['status' => 'rejected']);

                AuditService::log('payment.rejected', $payment, ['status' => 'pending'], ['status' => 'rejected', 'reason' => $validated['rejection_reason']]);

                NotificationService::send(
                    $transaction->user_id,
                    'payment_rejected',
                    'Pembayaran Ditolak',
                    "Bukti {$schedule->term_name} untuk {$transaction->transaction_code} ditolak: {$validated['rejection_reason']}",
                    route('pelanggan.transaksi.show', $transaction)
                );
            }
        });

        return redirect()->route('vendor.transactions.show', $transaction)
            ->with('success', $validated['decision'] === 'accepted' ? 'Pembayaran dikonfirmasi diterima.' : 'Pembayaran ditolak (tidak sesuai).');
    }

    public function schedules()
    {
        $vendor = auth()->user()->vendorProfile;
        $schedules = OrderSchedule::where('vendor_profile_id', $vendor->id)
            ->with(['transaction.user', 'transaction.package', 'transaction.documentations'])
            ->orderBy('event_date')
            ->get();

        return view('vendor.schedules.index', compact('vendor', 'schedules'));
    }

    public function uploadDocumentation(Request $request, Transaction $transaction)
    {
        Gate::authorize('actAsVendor', $transaction);

        if (!in_array($transaction->status, [TransactionStatus::SCHEDULED, TransactionStatus::EVENT_DONE, TransactionStatus::COMPLETED], true)) {
            return back()->with('error', 'Dokumentasi hanya dapat diunggah untuk pesanan yang sudah terjadwal.');
        }

        $validated = $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'caption' => 'nullable|string|max:255',
        ]);

        $path = $request->file('photo')->store("documentations/{$transaction->id}", 'public');

        Documentation::create([
            'transaction_id' => $transaction->id,
            'vendor_profile_id' => $transaction->vendor_profile_id,
            'image_path' => $path,
            'caption' => $validated['caption'] ?? null,
            'taken_at' => now(),
        ]);

        return back()->with('success', 'Foto dokumentasi hari-H berhasil diunggah.');
    }

    public function markEventDone(Transaction $transaction)
    {
        Gate::authorize('actAsVendor', $transaction);

        if ($transaction->status !== TransactionStatus::SCHEDULED) {
            return back()->with('error', 'Hanya pesanan berstatus scheduled yang dapat ditandai selesai.');
        }

        DB::transaction(function () use ($transaction) {
            $allPaid = $transaction->paymentSchedules()->where('status', '!=', 'paid')->count() === 0;

            $transaction->update([
                'status' => $allPaid ? TransactionStatus::COMPLETED : TransactionStatus::EVENT_DONE,
                'completed_at' => $allPaid ? now() : null,
            ]);

            OrderSchedule::where('transaction_id', $transaction->id)->update([
                'status' => $allPaid ? 'completed' : 'event_done',
                'event_done_at' => now(),
            ]);
        });

        return back()->with('success', 'Acara ditandai selesai. Pelanggan kini dapat melakukan pelunasan.');
    }

    public function reviews()
    {
        $vendor = auth()->user()->vendorProfile;
        $reviews = Review::where('vendor_profile_id', $vendor->id)
            ->with(['user', 'transaction.package'])
            ->latest()
            ->get();

        return view('vendor.reviews.index', compact('vendor', 'reviews'));
    }

    public function replyReview(Request $request, Review $review)
    {
        $vendor = auth()->user()->vendorProfile;
        if ($review->vendor_profile_id !== $vendor->id) {
            abort(403);
        }

        if ($review->vendor_reply !== null) {
            return back()->with('error', 'Anda sudah memberikan balasan untuk ulasan ini.');
        }

        $validated = $request->validate([
            'vendor_reply' => 'required|string|max:1000',
        ]);

        $review->update([
            'vendor_reply' => $validated['vendor_reply'],
            'replied_at' => now(),
        ]);

        return back()->with('success', 'Balasan ulasan berhasil dikirim.');
    }
}
