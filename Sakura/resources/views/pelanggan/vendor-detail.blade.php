@extends('layouts.public')

@section('title', $vendor->brand_name . ' - Sakura')

@section('content')
<div class="max-w-6xl mx-auto px-4 lg:px-8 py-10">
    <a href="{{ route('pelanggan.vendors') }}" class="text-xs text-brown hover:underline">&larr; Semua Vendor</a>

    <div class="mt-4 bg-cream rounded-3xl p-6 lg:p-8 border border-peach mb-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl text-darkbrown">{{ $vendor->brand_name }}</h1>
                <p class="text-sm text-muted mt-1">{{ $vendor->address ?? '-' }} • {{ $vendor->social_media ?? '' }}</p>
            </div>
            <div class="bg-white rounded-2xl px-5 py-3 border border-gray-100 text-center">
                <p class="text-xl font-bold text-amber-600">★ {{ number_format($vendor->rating ?? 0, 1) }}</p>
                <p class="text-xs text-muted">{{ $vendor->review_count ?? 0 }} ulasan</p>
            </div>
        </div>
        @if($vendor->description)
            <p class="text-sm text-darkbrown mt-4">{{ $vendor->description }}</p>
        @endif
    </div>

    <h2 class="font-serif text-2xl text-darkbrown mb-4">Paket Layanan</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        @forelse($vendor->packages as $package)
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="font-serif text-lg text-darkbrown mb-1">{{ $package->name }}</h3>
                    <p class="text-xs text-muted mb-3">{{ $package->location }} • {{ ucfirst($package->venue_type) }}</p>
                    <p class="text-sm font-bold text-darkbrown mb-4">Rp {{ number_format($package->base_price, 0, ',', '.') }}</p>
                </div>
                <a href="{{ route('pelanggan.paket.show', $package) }}" class="bg-brown text-white text-xs font-medium py-2 rounded-xl text-center">Lihat Detail</a>
            </div>
        @empty
            <p class="text-sm text-muted">Belum ada paket aktif.</p>
        @endforelse
    </div>

    <h2 class="font-serif text-2xl text-darkbrown mb-4">Ulasan Pelanggan</h2>
    <div class="space-y-4">
        @forelse($vendor->reviews as $review)
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-2">
                    <strong class="text-sm text-darkbrown">{{ $review->user->name }}</strong>
                    <span class="text-xs font-bold text-amber-600">★ {{ $review->rating }}/5</span>
                </div>
                <p class="text-sm text-darkbrown">{{ $review->comment }}</p>
                @if($review->vendor_reply)
                    <div class="mt-3 bg-cream rounded-xl p-3 text-xs text-darkbrown">
                        <strong>Balasan Vendor:</strong> {{ $review->vendor_reply }}
                    </div>
                @endif
            </div>
        @empty
            <p class="text-sm text-muted">Belum ada ulasan.</p>
        @endforelse
    </div>
</div>
@endsection
