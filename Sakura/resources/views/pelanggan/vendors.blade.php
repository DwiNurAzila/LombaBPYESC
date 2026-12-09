@extends('layouts.public')

@section('title', 'Daftar Vendor Terverifikasi - Sakura')

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    <div class="mb-6">
        <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-1">Mitra Resmi Terverifikasi</p>
        <h1 class="font-serif text-3xl lg:text-4xl text-darkbrown mb-2">Katalog Vendor Wedding Organizer</h1>
        <p class="text-sm text-muted">Temukan mitra wedding organizer terpercaya beserta portofolio acara nyata dan paket layanan aktif.</p>
    </div>

    <!-- Pencarian & Filter Kota -->
    <form method="GET" action="{{ route('pelanggan.vendors') }}" class="bg-cream rounded-2xl p-4 lg:p-5 border border-peach mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div class="lg:col-span-2">
            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Cari Vendor</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama vendor atau spesialisasi..." class="w-full bg-white rounded-xl px-3.5 py-2.5 text-sm border border-gray-200 outline-none">
        </div>
        <div class="lg:col-span-2">
            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Filter Kota</label>
            <input type="text" name="city" value="{{ request('city') }}" placeholder="Yogyakarta, Jakarta, Bandung..." class="w-full bg-white rounded-xl px-3.5 py-2.5 text-sm border border-gray-200 outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-brown hover:bg-darkbrown text-white text-sm font-medium py-2.5 px-4 rounded-xl transition-colors">Cari</button>
            <a href="{{ route('pelanggan.vendors') }}" class="bg-white border border-gray-200 text-darkbrown text-sm py-2.5 px-3 rounded-xl hover:bg-gray-50">Reset</a>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($vendors as $vendor)
            <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                <div>
                    <div class="h-24 bg-gradient-to-r from-peach/70 to-cream relative overflow-hidden">
                        @if($vendor->coverBannerUrl())
                            <img src="{{ $vendor->coverBannerUrl() }}" alt="{{ $vendor->brand_name }}" loading="lazy" class="w-full h-full object-cover">
                        @endif
                        <span class="absolute top-3 right-3 bg-white/95 text-emerald-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">Terverifikasi</span>
                    </div>

                    <div class="px-6 pb-4">
                        <div class="-mt-8 mb-3 flex items-end justify-between gap-3">
                            @if($vendor->logoUrl())
                                <img src="{{ $vendor->logoUrl() }}" alt="Logo {{ $vendor->brand_name }}" loading="lazy" class="w-16 h-16 rounded-2xl object-cover border-2 border-white shadow-sm bg-white shrink-0">
                            @else
                                <div class="w-16 h-16 rounded-2xl border-2 border-white shadow-sm bg-brown text-white font-serif text-xl font-bold flex items-center justify-center shrink-0">
                                    {{ strtoupper(mb_substr($vendor->brand_name, 0, 2)) }}
                                </div>
                            @endif
                            <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full">★ {{ number_format($vendor->rating ?? 0, 1) }} ({{ $vendor->review_count ?? 0 }})</span>
                        </div>

                        <h2 class="font-serif text-xl text-darkbrown leading-snug">{{ $vendor->brand_name }}</h2>
                        <p class="text-xs text-muted mt-1">{{ $vendor->address ?? 'Indonesia' }}</p>
                        <p class="text-xs text-darkbrown/80 mt-3 line-clamp-2">{{ $vendor->description ?? 'Mitra Wedding Organizer terverifikasi Sakura.' }}</p>

                        <div class="mt-4 flex items-center gap-3 text-[11px] font-medium text-brown">
                            <span class="bg-cream px-2.5 py-1 rounded-lg">{{ $vendor->packages_count ?? 0 }} Paket Aktif</span>
                            <span class="bg-cream px-2.5 py-1 rounded-lg">{{ $vendor->portfolios_count ?? 0 }} Album Portofolio</span>
                        </div>
                    </div>
                </div>

                <div class="px-6 pb-5 pt-2">
                    <a href="{{ route('pelanggan.vendors.show', $vendor) }}" class="block w-full bg-cream hover:bg-peach text-darkbrown text-xs font-semibold py-2.5 px-4 rounded-xl text-center transition-colors">
                        Lihat Profil &amp; Portofolio →
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-cream rounded-2xl p-10 text-center border border-dashed border-brown/20">
                <p class="text-muted text-sm">Tidak ada vendor terverifikasi yang sesuai dengan pencarian Anda.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
