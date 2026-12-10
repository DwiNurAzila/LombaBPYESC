@extends('layouts.vendor')

@section('title', 'Transaksi - Sakura Vendor')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl text-darkbrown">Transaksi &amp; Rincian Biaya</h1>
            <p class="text-sm text-muted mt-1">Kelola rincian biaya resmi, konfirmasi pembayaran DP/pelunasan, dan pantau progres pesanan.</p>
        </div>
        <span class="px-3.5 py-1.5 rounded-full bg-white border border-brown/15 text-xs font-semibold text-darkbrown shadow-2xs self-start sm:self-auto">
            {{ $transactions->count() }} Transaksi
        </span>
    </div>

    <div class="bg-white rounded-3xl border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FAF6F1] text-darkbrown border-b border-brown/10 text-xs uppercase tracking-wider">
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
            <tbody class="divide-y divide-brown/10">
                @forelse($transactions as $trx)
                <tr class="hover:bg-[#FAF6F1]/70 transition-colors">
                    <td class="px-5 py-4 font-mono text-xs text-muted">{{ $trx->transaction_code }}</td>
                    <td class="px-5 py-4 font-semibold text-darkbrown">{{ $trx->user->name }}</td>
                    <td class="px-5 py-4 text-darkbrown/80">{{ $trx->package?->name ?? '-' }}</td>
                    <td class="px-5 py-4 text-muted">{{ $trx->event_date->format('d M Y') }}</td>
                    <td class="px-5 py-4 font-bold text-darkbrown whitespace-nowrap">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $trx->status->badgeClass() }}">
                            {{ $trx->status->label() }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('vendor.transactions.show', $trx) }}" class="inline-block bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs font-semibold px-4 py-2 rounded-xl transition-colors">
                            Kelola
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-10 text-center text-muted">Belum ada transaksi masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
