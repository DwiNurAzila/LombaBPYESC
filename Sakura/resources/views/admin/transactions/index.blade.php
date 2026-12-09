@extends('layouts.admin')

@section('title', 'Monitoring Transaksi - Admin Sakura')

@section('content')
    <div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Monitoring Transaksi (Read-Only)</h1>
            <p class="text-slate-500 text-sm mt-1">Pantau seluruh transaksi, rincian biaya, dan bukti pembayaran secara transparan.</p>
        </div>
        <div class="flex gap-2 text-xs">
            @foreach(['all' => 'Semua', 'active' => 'Berjalan', 'history' => 'Selesai/Batal'] as $key => $label)
                <a href="{{ route('admin.transactions.index', ['filter' => $key]) }}" class="px-3.5 py-2 rounded-lg border font-medium {{ $filter === $key ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200' }}">
                    {{ $label }} ({{ $counts[$key] ?? 0 }})
                </a>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                <tr>
                    <th class="px-5 py-4">Kode</th>
                    <th class="px-5 py-4">Pelanggan</th>
                    <th class="px-5 py-4">Vendor</th>
                    <th class="px-5 py-4">Paket</th>
                    <th class="px-5 py-4">Total</th>
                    <th class="px-5 py-4">Bukti Bayar</th>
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
                    <td class="px-5 py-4">{{ $trx->package?->name ?? '-' }}</td>
                    <td class="px-5 py-4 font-semibold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-4 text-xs">
                        @forelse($trx->payments as $pay)
                            <div>
                                <a href="{{ route('payments.proof', $pay) }}" target="_blank" class="text-brown hover:underline">
                                    {{ $pay->schedule?->term_name ?? 'Termin' }} ({{ $pay->status }})
                                </a>
                            </div>
                        @empty
                            <span class="text-slate-400">-</span>
                        @endforelse
                    </td>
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
                    <td colspan="8" class="px-5 py-8 text-center text-slate-400">Belum ada transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
