<?php

namespace App\Http\Controllers;

use App\Models\Dispute;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class AdminDisputeController extends Controller
{
    public function index()
    {
        $disputes = Dispute::with(['transaction.user', 'transaction.vendorProfile', 'opener'])
            ->latest()
            ->get();

        return view('admin.disputes.index', compact('disputes'));
    }

    public function show(Dispute $dispute)
    {
        $dispute->load([
            'transaction.user',
            'transaction.vendorProfile',
            'transaction.consultation.messages.sender',
            'transaction.quotes.items',
            'transaction.payments',
            'evidences.uploader',
            'opener',
            'resolver',
        ]);

        return view('admin.disputes.show', compact('dispute'));
    }

    public function resolve(Request $request, Dispute $dispute)
    {
        $validated = $request->validate([
            'status' => 'required|in:resolved_customer,resolved_vendor,closed',
            'admin_decision' => 'required|string|max:2000',
        ]);

        $oldStatus = $dispute->status;

        $dispute->update([
            'status' => $validated['status'],
            'admin_decision' => $validated['admin_decision'],
            'resolved_by' => auth()->id(),
            'resolved_at' => now(),
        ]);

        AuditService::log('dispute.resolved', $dispute, ['status' => $oldStatus], ['status' => $validated['status'], 'decision' => $validated['admin_decision']]);

        $trx = $dispute->transaction;
        foreach ([$trx->user_id, $trx->vendorProfile->user_id] as $uid) {
            NotificationService::send(
                $uid,
                'dispute_resolved',
                'Keputusan Sengketa Admin',
                "Sengketa {$trx->transaction_code} diputuskan: {$validated['admin_decision']}",
                $uid === $trx->user_id ? route('pelanggan.transaksi.show', $trx) : route('vendor.transactions.show', $trx)
            );
        }

        return back()->with('success', 'Keputusan sengketa berhasil disimpan.');
    }
}
