@extends(Auth::user()->isAdmin() ? 'layouts.admin' : (Auth::user()->isVendor() ? 'layouts.vendor' : 'layouts.public'))

@section('title', 'Invoice ' . $invoice->invoice_number . ' - Sakura')

@section('content')
<div class="max-w-3xl mx-auto px-4 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <p class="text-xs text-muted uppercase font-semibold">Invoice Resmi</p>
            <h1 class="font-serif text-3xl text-darkbrown">{{ $invoice->invoice_number }}</h1>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()" class="bg-white border border-gray-300 text-darkbrown text-xs font-semibold px-4 py-2 rounded-xl">Cetak</button>
            <a href="{{ route('documents.invoice.pdf', $invoice) }}" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-4 py-2 rounded-xl">Download PDF</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 lg:p-8 border border-gray-200 shadow-sm space-y-4 text-sm">
        <div class="flex justify-between items-center border-b border-gray-100 pb-4">
            <div>
                <p class="text-xs text-muted">Transaksi: <strong class="font-mono">{{ $invoice->transaction->transaction_code }}</strong></p>
                <p class="text-xs text-muted">Terbit: {{ $invoice->issued_at?->format('d M Y') ?? '-' }} • Jatuh Tempo: {{ $invoice->due_date?->format('d M Y') ?? '-' }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $invoice->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-800' }}">{{ $invoice->status }}</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div>
                <p class="text-muted">Ditagihkan Kepada:</p>
                <p class="font-bold text-darkbrown">{{ $invoice->transaction->user->name }}</p>
                <p>{{ $invoice->transaction->user->email }}</p>
            </div>
            <div>
                <p class="text-muted">Rekening Penerima (Vendor):</p>
                <p class="font-bold text-darkbrown">{{ $invoice->transaction->vendorProfile->brand_name }}</p>
                <p>{{ $invoice->transaction->vendorProfile->bank_name ?? '-' }} {{ $invoice->transaction->vendorProfile->bank_account_number ?? '-' }}</p>
            </div>
        </div>

        <div class="bg-cream rounded-xl p-4 flex justify-between items-center">
            <div>
                <p class="font-semibold text-darkbrown">{{ $invoice->paymentSchedule?->term_name ?? 'Pembayaran Termin' }}</p>
                <p class="text-xs text-muted">{{ $invoice->transaction->package?->name ?? '-' }}</p>
            </div>
            <p class="text-xl font-bold text-darkbrown">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</p>
        </div>
    </div>
</div>
@endsection
