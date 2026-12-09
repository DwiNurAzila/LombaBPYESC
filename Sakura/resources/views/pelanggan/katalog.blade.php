@extends('layouts.public')

@section('title', 'Katalog Paket - Sakura')

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    <div class="mb-6">
        <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-1">Katalog Terverifikasi</p>
        <h1 class="font-serif text-3xl lg:text-4xl text-darkbrown">Katalog Paket Wedding Organizer</h1>
        <p class="text-sm text-muted mt-1">Cari paket sesuai kota, tipe venue (indoor/outdoor), dan anggaran Anda.</p>
    </div>

    <!-- Filter & Search -->
    <form method="GET" action="{{ route('pelanggan.katalog') }}" class="bg-cream rounded-2xl p-4 lg:p-5 border border-peach mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div class="lg:col-span-2">
            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Cari Paket</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama paket, konsep..." class="w-full bg-white rounded-xl px-3 py-2.5 text-sm border border-gray-200 outline-none">
        </div>
        <div>
            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Kota</label>
            <input type="text" name="location" value="{{ request('location') }}" placeholder="Jakarta, Bandung..." class="w-full bg-white rounded-xl px-3 py-2.5 text-sm border border-gray-200 outline-none">
        </div>
        <div>
            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Tipe Venue</label>
            <select name="venue_type" class="w-full bg-white rounded-xl px-3 py-2.5 text-sm border border-gray-200 outline-none">
                <option value="">Semua Tipe</option>
                <option value="indoor" {{ request('venue_type') === 'indoor' ? 'selected' : '' }}>Indoor</option>
                <option value="outdoor" {{ request('venue_type') === 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                <option value="hybrid" {{ request('venue_type') === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
            </select>
        </div>
        <div>
            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Harga Maksimal</label>
            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Contoh: 50000000" class="w-full bg-white rounded-xl px-3 py-2.5 text-sm border border-gray-200 outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-brown hover:bg-darkbrown text-white text-sm font-medium py-2.5 px-4 rounded-xl transition-colors">Filter</button>
            <a href="{{ route('pelanggan.katalog') }}" class="bg-white border border-gray-200 text-darkbrown text-sm py-2.5 px-3 rounded-xl hover:bg-gray-50">Reset</a>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($packages as $package)
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow">
                <div class="relative h-52 bg-cream overflow-hidden">
                    @if($package->coverThumbnailUrl())
                        <img src="{{ $package->coverThumbnailUrl() }}" alt="{{ $package->name }}" loading="lazy" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-peach/40 font-serif text-lg text-darkbrown px-4 text-center">{{ $package->name }}</div>
                    @endif
                    <span class="absolute top-3 right-3 bg-darkbrown/80 text-white text-[10px] px-2.5 py-1 rounded-full">{{ $package->location }}</span>
                    <span class="absolute top-3 left-3 bg-white/90 text-darkbrown text-[10px] font-semibold uppercase px-2.5 py-1 rounded-full">{{ $package->venue_type }}</span>
                    @if($package->images->count() > 1)
                        <span class="absolute bottom-2.5 right-2.5 bg-black/60 text-white text-[10px] font-medium px-2 py-0.5 rounded-full">{{ $package->images->count() }} Foto</span>
                    @endif
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex justify-between items-center text-[11px] text-brown font-semibold mb-1">
                        <span>{{ $package->vendor->brand_name }}</span>
                        <span>★ {{ number_format($package->vendor->rating ?? 0, 1) }} ({{ $package->vendor->review_count ?? 0 }})</span>
                    </div>
                    <h2 class="font-serif text-xl text-darkbrown mb-2">{{ $package->name }}</h2>
                    <p class="text-xs text-muted mb-4 line-clamp-2 flex-1">{{ $package->description }}</p>
                    <div class="bg-cream rounded-xl p-3 text-xs space-y-1 mb-4">
                        <div class="flex justify-between"><span class="text-muted">Kapasitas</span><span class="font-semibold">{{ $package->guest_capacity }} Tamu</span></div>
                        <div class="flex justify-between"><span class="text-muted">Durasi</span><span class="font-semibold">{{ $package->duration_hours }} Jam</span></div>
                        <div class="flex justify-between"><span class="text-muted">Mulai Dari</span><span class="font-bold text-darkbrown">Rp {{ number_format($package->base_price, 0, ',', '.') }}</span></div>
                    </div>
                    <a href="{{ route('pelanggan.paket.show', $package) }}" class="w-full bg-brown hover:bg-darkbrown text-white text-xs font-medium py-2.5 rounded-xl text-center transition-colors">
                        Lihat Detail & Ajukan Konsultasi →
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-cream rounded-2xl p-10 text-center border border-dashed border-brown/20">
                <p class="text-muted text-sm">Tidak ada paket yang cocok dengan filter Anda.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
