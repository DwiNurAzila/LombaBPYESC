@extends('layouts.public')

@section('title', 'Detail Pesanan - Sakura')

@section('content')
<div class="max-w-3xl mx-auto px-4 lg:px-8 py-12">
    <a href="{{ route('pelanggan.pesanan') }}" class="text-xs text-brown hover:underline">&larr; Kembali ke Pesanan Saya</a>
    <div class="mt-4 bg-white rounded-2xl border border-gray-200 p-6 space-y-3">
        <h1 class="font-serif text-2xl text-darkbrown">Pesanan #{{ $booking->id }}</h1>
        <p class="text-sm text-muted">Paket: <strong class="text-darkbrown">{{ $booking->package->name }}</strong></p>
        <p class="text-sm text-muted">Vendor: <strong class="text-darkbrown">{{ $booking->package->vendor->brand_name }}</strong></p>
        <p class="text-sm text-muted">Tanggal Acara: <strong class="text-darkbrown">{{ $booking->booking_date }}</strong></p>
        <p class="text-sm text-muted">Total Harga: <strong class="text-darkbrown">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></p>
        <p class="text-sm text-muted">Status: <strong class="uppercase text-darkbrown">{{ $booking->status }}</strong></p>
    </div>
</div>
@endsection
