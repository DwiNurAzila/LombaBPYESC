@extends(Auth::user()->isAdmin() ? 'layouts.admin' : (Auth::user()->isVendor() ? 'layouts.vendor' : 'layouts.public'))

@section('title', 'Kontrak ' . $contract->contract_number . ' - Sakura')

@section('content')
<div class="max-w-4xl mx-auto px-4 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <p class="text-xs text-muted uppercase font-semibold">Kontrak Digital</p>
            <h1 class="font-serif text-3xl text-darkbrown">{{ $contract->contract_number }}</h1>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()" class="bg-white border border-gray-300 text-darkbrown text-xs font-semibold px-4 py-2 rounded-xl">Cetak</button>
            <a href="{{ route('documents.contract.pdf', $transaction) }}" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-4 py-2 rounded-xl">Download PDF</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 lg:p-8 border border-gray-200 shadow-sm space-y-5 text-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-b border-gray-100 pb-4">
            <div><span class="text-xs text-muted block">Pelanggan</span><strong>{{ $contract->customer_signed_name }}</strong></div>
            <div><span class="text-xs text-muted block">Vendor</span><strong>{{ $contract->vendor_signed_name }}</strong></div>
            <div><span class="text-xs text-muted block">Kode Transaksi</span><strong class="font-mono">{{ $transaction->transaction_code }}</strong></div>
            <div><span class="text-xs text-muted block">Tanggal Acara</span><strong>{{ $transaction->event_date->format('d M Y') }}</strong></div>
        </div>

        <div class="whitespace-pre-line text-xs leading-relaxed bg-cream/60 p-4 rounded-xl border border-peach">{{ $contract->terms_snapshot }}</div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-gray-100 text-xs">
            <div class="bg-green-50 p-4 rounded-xl border border-green-200">
                <p class="font-bold text-green-900">Persetujuan Pelanggan</p>
                <p>{{ $contract->customer_signed_name }}</p>
                <p class="text-green-700">{{ $contract->customer_signed_at->format('d M Y H:i') }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-xl border border-green-200">
                <p class="font-bold text-green-900">Persetujuan Vendor</p>
                <p>{{ $contract->vendor_signed_name }}</p>
                <p class="text-green-700">{{ $contract->vendor_signed_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
