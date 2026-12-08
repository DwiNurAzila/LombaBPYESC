@extends('layouts.admin')

@section('title', 'Monitoring Transaksi - Admin Sakura')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Monitoring Transaksi</h1>
        <p class="text-slate-500 text-sm mt-1">Pantau seluruh pemesanan antar pelanggan dan vendor.</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4">ID</th>
                    <th class="px-6 py-4">Pelanggan</th>
                    <th class="px-6 py-4">Vendor</th>
                    <th class="px-6 py-4">Paket</th>
                    <th class="px-6 py-4">Tanggal Acara</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($bookings as $booking)
                <tr>
                    <td class="px-6 py-4 font-mono text-xs">#{{ $booking->id }}</td>
                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $booking->user->name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $booking->package->vendor->brand_name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $booking->package->name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $booking->booking_date }}</td>
                    <td class="px-6 py-4 font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 uppercase text-xs font-semibold">{{ $booking->status }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-slate-400">Belum ada transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
