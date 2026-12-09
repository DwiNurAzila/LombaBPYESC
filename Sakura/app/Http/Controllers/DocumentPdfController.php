<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Transaction;
use App\Services\SimplePdfService;
use Illuminate\Support\Facades\Gate;

class DocumentPdfController extends Controller
{
    public function showContract(Transaction $transaction)
    {
        Gate::authorize('view', $transaction);

        $contract = $transaction->contract()->firstOrFail();
        $transaction->load(['user', 'vendorProfile', 'package', 'paymentSchedules', 'quotes.cancellationRules']);

        return view('documents.contract', compact('transaction', 'contract'));
    }

    public function downloadContractPdf(Transaction $transaction)
    {
        Gate::authorize('view', $transaction);

        $contract = $transaction->contract()->firstOrFail();
        $transaction->load(['user', 'vendorProfile', 'package', 'paymentSchedules']);

        $lines = [
            'Nomor Kontrak    : ' . $contract->contract_number,
            'Kode Transaksi   : ' . $transaction->transaction_code,
            'Pelanggan        : ' . $contract->customer_signed_name,
            'Vendor           : ' . $contract->vendor_signed_name,
            'Paket            : ' . ($transaction->package?->name ?? '-'),
            'Tanggal Acara    : ' . $transaction->event_date->format('d M Y'),
            'Total Kontrak    : Rp ' . number_format($transaction->total_amount, 0, ',', '.'),
            '',
            'Ringkasan Ketentuan & Jadwal Pembayaran:',
        ];

        foreach ($transaction->paymentSchedules as $s) {
            $lines[] = "- {$s->term_name}: Rp " . number_format($s->amount, 0, ',', '.') . ' (Jatuh tempo: ' . ($s->due_date?->format('d M Y') ?? '-') . ')';
        }

        $lines[] = '';
        $lines[] = 'Persetujuan Digital:';
        $lines[] = "- Pelanggan: {$contract->customer_signed_name} pada {$contract->customer_signed_at->format('d M Y H:i')}";
        $lines[] = "- Vendor   : {$contract->vendor_signed_name} pada {$contract->vendor_signed_at->format('d M Y H:i')}";

        $pdf = SimplePdfService::fromLines('SAKURA - KONTRAK LAYANAN WEDDING ORGANIZER', $lines);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$contract->contract_number}.pdf\"",
        ]);
    }

    public function showInvoice(Invoice $invoice)
    {
        Gate::authorize('view', $invoice->transaction);
        $invoice->load(['transaction.user', 'transaction.vendorProfile', 'transaction.package', 'paymentSchedule']);

        return view('documents.invoice', compact('invoice'));
    }

    public function downloadInvoicePdf(Invoice $invoice)
    {
        Gate::authorize('view', $invoice->transaction);
        $invoice->load(['transaction.user', 'transaction.vendorProfile', 'transaction.package', 'paymentSchedule']);

        $trx = $invoice->transaction;
        $lines = [
            'Nomor Invoice    : ' . $invoice->invoice_number,
            'Kode Transaksi   : ' . $trx->transaction_code,
            'Status           : ' . strtoupper($invoice->status),
            'Tanggal Terbit   : ' . ($invoice->issued_at?->format('d M Y') ?? now()->format('d M Y')),
            'Jatuh Tempo      : ' . ($invoice->due_date?->format('d M Y') ?? '-'),
            '',
            'Ditagihkan Kepada: ' . $trx->user->name . ' (' . $trx->user->email . ')',
            'Vendor Penerima  : ' . $trx->vendorProfile->brand_name,
            'Rekening Vendor  : ' . ($trx->vendorProfile->bank_name ?? '-') . ' ' . ($trx->vendorProfile->bank_account_number ?? '-'),
            '',
            'Termin           : ' . ($invoice->paymentSchedule?->term_name ?? '-'),
            'Nominal Tagihan  : Rp ' . number_format($invoice->amount, 0, ',', '.'),
        ];

        $pdf = SimplePdfService::fromLines('SAKURA - INVOICE PEMBAYARAN', $lines);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$invoice->invoice_number}.pdf\"",
        ]);
    }
}
