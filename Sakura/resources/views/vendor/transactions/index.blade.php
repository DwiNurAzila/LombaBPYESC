@extends('layouts.vendor')

@section('title', 'History Transaksi - Sakura Vendor')

@section('content')
    <div class="mb-6">
        <h1 class="font-serif text-3xl text-darkbrown">Transaksi & Rincian Biaya</h1>
        <p class="text-sm text-muted mt-1">Kelola rincian biaya, konfirmasi pembayaran DP/pelunasan, dan pantau seluruh transaksi.</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-cream text-darkbrown border-b border-brown/10">
                <tr>
                    <th class="px-5 py-4">Kode</th>
                    <th class="px-5 py-4">Pelanggan</th>
                    <th class="px-5 py-4">Paket</th>
                    <th class="px-5 py-4">Tanggal Acara</th>
                    <th class="px-5 py-4">Total</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($transactions as $trx)
                <tr>
                    <td class="px-5 py-4 font-mono text-xs">{{ $trx->transaction_code }}</td>
                    <td class="px-5 py-4 font-semibold text-darkbrown">{{ $trx->user->name }}</td>
                    <td class="px-5 py-4">{{ $trx->package?->name ?? '-' }}</td>
                    <td class="px-5 py-4">{{ $trx->event_date->format('d M Y') }}</td>
                    <td class="px-5 py-4 font-semibold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $trx->status->badgeClass() }}">
                            {{ $trx->status->label() }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('vendor.transactions.show', $trx) }}" class="bg-brown hover:bg-darkbrown text-white text-xs font-medium px-4 py-2 rounded-lg">Kelola</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-muted">Belum ada transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
