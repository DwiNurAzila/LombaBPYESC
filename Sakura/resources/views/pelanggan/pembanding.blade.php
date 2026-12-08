@extends('layouts.public')

@section('title', 'Pembanding Paket - Sakura')

@section('content')
<div class="max-w-6xl mx-auto px-4 lg:px-8 py-12">
    <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-2">Khusus Pelanggan</p>
    <h1 class="font-serif text-3xl text-darkbrown mb-2">Pembanding Paket Vendor</h1>
    <p class="text-sm text-muted mb-8">Bandingkan harga, kapasitas tamu, durasi, dan fasilitas antar paket secara berdampingan.</p>

    <div class="bg-white rounded-2xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-cream text-darkbrown border-b border-brown/10">
                <tr>
                    <th class="px-6 py-4">Nama Paket</th>
                    <th class="px-6 py-4">Vendor</th>
                    <th class="px-6 py-4">Lokasi</th>
                    <th class="px-6 py-4">Kapasitas</th>
                    <th class="px-6 py-4">Durasi</th>
                    <th class="px-6 py-4">Harga Dasar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($packages as $package)
                <tr>
                    <td class="px-6 py-4 font-semibold text-darkbrown">{{ $package->name }}</td>
                    <td class="px-6 py-4">{{ $package->vendor->brand_name }}</td>
                    <td class="px-6 py-4">{{ $package->location }}</td>
                    <td class="px-6 py-4">{{ $package->guest_capacity }} Tamu</td>
                    <td class="px-6 py-4">{{ $package->duration_hours }} Jam</td>
                    <td class="px-6 py-4 font-bold">Rp {{ number_format($package->base_price, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-muted">Belum ada paket untuk dibandingkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
