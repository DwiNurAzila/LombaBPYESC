<?php

namespace App\Http\Controllers;

use App\Models\Dispute;
use App\Models\DisputeEvidence;
use App\Models\Transaction;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DisputeController extends Controller
{
    public function store(Request $request, Transaction $transaction)
    {
        Gate::authorize('view', $transaction);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string|max:2000',
            'evidence' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'evidence_description' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $transaction, $validated) {
            $dispute = Dispute::create([
                'transaction_id' => $transaction->id,
                'opened_by' => auth()->id(),
                'title' => $validated['title'],
                'description' => $validated['description'],
                'status' => 'open',
            ]);

            if ($request->hasFile('evidence')) {
                $file = $request->file('evidence');
                $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
                $path = $file->storeAs("disputes/{$dispute->id}", Str::uuid()->toString() . '.' . $ext, 'local');

                DisputeEvidence::create([
                    'dispute_id' => $dispute->id,
                    'uploaded_by' => auth()->id(),
                    'file_path' => $path,
                    'description' => $validated['evidence_description'] ?? 'Bukti awal sengketa',
                ]);
            }

            AuditService::log('dispute.opened', $dispute, null, ['transaction_id' => $transaction->id, 'title' => $validated['title']]);

            NotificationService::notifyAdmins(
                'dispute_opened',
                'Sengketa Transaksi Baru',
                "Sengketa untuk {$transaction->transaction_code}: {$validated['title']}",
                route('admin.disputes.show', $dispute)
            );
        });

        return back()->with('success', 'Sengketa dan bukti berhasil diajukan ke Admin.');
    }

    public function addEvidence(Request $request, Dispute $dispute)
    {
        Gate::authorize('view', $dispute->transaction);

        $validated = $request->validate([
            'evidence' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'description' => 'nullable|string|max:255',
        ]);

        $file = $request->file('evidence');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
        $path = $file->storeAs("disputes/{$dispute->id}", Str::uuid()->toString() . '.' . $ext, 'local');

        DisputeEvidence::create([
            'dispute_id' => $dispute->id,
            'uploaded_by' => auth()->id(),
            'file_path' => $path,
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Bukti tambahan berhasil diunggah.');
    }

    public function viewEvidence(DisputeEvidence $evidence)
    {
        Gate::authorize('view', $evidence->dispute->transaction);

        if (!Storage::disk('local')->exists($evidence->file_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($evidence->file_path);
    }
}
