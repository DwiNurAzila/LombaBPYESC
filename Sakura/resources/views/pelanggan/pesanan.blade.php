@extends('layouts.public')

@section('title', 'Pesanan Saya - Sakura')

@section('content')
<div class="max-w-6xl mx-auto px-4 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif text-3xl text-darkbrown">Pesanan Saya</h1>
            <p class="text-sm text-muted mt-1">Transaksi berjalan milik <strong>{{ Auth::user()->name }}</strong>.</p>
        </div>
        <a href="{{ route('pelanggan.riwayat') }}" class="text-xs font-semibold text-brown hover:underline">Lihat Riwayat Selesai / Dibatalkan →</a>
    </div>

    <div class="space-y-4">
        @forelse($transactions as $trx)
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="font-mono text-xs text-muted">{{ $trx->transaction_code }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $trx->status->badgeClass() }}">
                            {{ $trx->status->label() }}
                        </span>
                    </div>
                    <h2 class="font-serif text-xl text-darkbrown">{{ $trx->package?->name ?? 'Paket Khusus' }}</h2>
                    <p class="text-xs text-muted">{{ $trx->vendorProfile->brand_name }} • Tanggal Acara: <strong>{{ $trx->event_date->format('d M Y') }}</strong> • Total: <strong>Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</strong></p>
                </div>
                <a href="{{ route('pelanggan.transaksi.show', $trx) }}" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-5 py-2.5 rounded-xl text-center whitespace-nowrap">
                    Detail Transaksi →
                </a>
            </div>
        @empty
            <div class="bg-cream rounded-2xl p-10 text-center border border-dashed border-brown/20">
                <p class="text-sm text-muted">Belum ada pesanan berjalan. Ajukan konsultasi melalui katalog paket untuk memulai.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
