<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PaymentProofController extends Controller
{
    public function show(Payment $payment)
    {
        Gate::authorize('view', $payment->transaction);

        if (!Storage::disk('local')->exists($payment->proof_path)) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('local')->response($payment->proof_path);
    }
}
