@extends('layouts.public')

@section('title', 'Pesanan Saya - Sakura')

@section('content')
<div class="max-w-5xl mx-auto px-4 lg:px-8 py-12">
    <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-2">Data Pribadi Pelanggan</p>
    <h1 class="font-serif text-3xl text-darkbrown mb-2">Pesanan Saya</h1>
    <p class="text-sm text-muted mb-8">Daftar pesanan milik <strong>{{ Auth::user()->email }}</strong>.</p>

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-cream text-darkbrown border-b border-brown/10">
                <tr>
                    <th class="px-6 py-4">Paket</th>
                    <th class="px-6 py-4">Vendor</th>
                    <th class="px-6 py-4">Tanggal Acara</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $booking)
                <tr>
                    <td class="px-6 py-4 font-semibold text-darkbrown">{{ $booking->package->name }}</td>
                    <td class="px-6 py-4">{{ $booking->package->vendor->brand_name }}</td>
                    <td class="px-6 py-4">{{ $booking->booking_date }}</td>
                    <td class="px-6 py-4 font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 uppercase text-xs font-semibold">{{ $booking->status }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('pelanggan.pesanan.show', $booking) }}" class="text-brown hover:underline text-xs font-medium">Lihat</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-muted">Belum ada pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
