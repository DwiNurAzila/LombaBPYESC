@extends('layouts.admin')

@section('title', 'Riwayat Transaksi - Admin Sakura')

@section('content')
    @include('admin.partials.group-tabs', ['group' => 'transaksi'])
    <div class="mb-4">
        <p class="text-slate-600 text-sm">Daftar transaksi selesai (completed), dibatalkan (cancelled), atau kedaluwarsa (expired).</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                <tr>
                    <th class="px-5 py-4">Kode</th>
                    <th class="px-5 py-4">Pelanggan</th>
                    <th class="px-5 py-4">Vendor</th>
                    <th class="px-5 py-4">Tanggal Acara</th>
                    <th class="px-5 py-4">Total</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4 text-right">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $trx)
                <tr>
                    <td class="px-5 py-4 font-mono text-xs">{{ $trx->transaction_code }}</td>
                    <td class="px-5 py-4 font-semibold text-slate-800">{{ $trx->user->name ?? '-' }}</td>
                    <td class="px-5 py-4">{{ $trx->vendorProfile->brand_name ?? '-' }}</td>
                    <td class="px-5 py-4">{{ $trx->event_date->format('d M Y') }}</td>
                    <td class="px-5 py-4 font-semibold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $trx->status->badgeClass() }}">
                            {{ $trx->status->label() }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('admin.transactions.show', $trx) }}" class="bg-slate-900 hover:bg-slate-800 text-white px-3 py-1.5 rounded-lg text-xs font-medium">Lihat</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-slate-400">Belum ada riwayat transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
