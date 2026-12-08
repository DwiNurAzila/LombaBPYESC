@extends('layouts.vendor')

@section('title', 'Konsultasi & Jadwal - Sakura Vendor')

@section('content')
    <div class="mb-6">
        <h1 class="font-serif text-3xl text-darkbrown">Konsultasi, Jadwal & Riwayat</h1>
        <p class="text-sm text-muted mt-1">Hanya dapat diakses oleh vendor berstatus <strong>approved</strong> dan hanya menampilkan data milik {{ $vendor->brand_name }}.</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-cream text-darkbrown border-b border-brown/10">
                <tr>
                    <th class="px-6 py-4">Pelanggan</th>
                    <th class="px-6 py-4">Paket</th>
                    <th class="px-6 py-4">Tanggal Acara</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $booking)
                <tr>
                    <td class="px-6 py-4 font-semibold text-darkbrown">{{ $booking->user->name }}</td>
                    <td class="px-6 py-4">{{ $booking->package->name }}</td>
                    <td class="px-6 py-4">{{ $booking->booking_date }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 uppercase text-xs font-semibold">{{ $booking->status }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-muted">Belum ada jadwal atau riwayat pesanan untuk perusahaan Anda.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
