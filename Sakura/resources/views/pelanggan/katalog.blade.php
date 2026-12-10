@extends('layouts.public')

@section('title', 'Katalog Paket - Sakura')

@section('content')
@php
    $hasAnyQuickFilter = request()->filled('category')
        || request()->filled('categories')
        || request()->filled('venue_type')
        || request()->filled('venue_types')
        || request()->filled('max_price')
        || request()->filled('min_rating');

    $activeAreaLabel = !empty($selectedLocations)
        ? implode(', ', $selectedLocations)
        : 'Seluruh Indonesia';
@endphp

<div class="bg-gradient-to-b from-[#FAF3EC] via-[#FAF6F1] to-[#FCF9F6] min-h-screen py-8 lg:py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">

        <!-- Hero Section + Trust Pills -->
        <div class="mb-8">
            <div class="flex flex-wrap items-center gap-2.5 mb-5">
                <span class="inline-flex items-center gap-2 bg-white border border-brown/15 text-darkbrown text-xs font-medium px-3.5 py-1.5 rounded-full shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brown"></span>
                    {{ $totalCatalogPackages }} Paket Terkurasi • {{ $totalVerifiedVendors }} Vendor Terverifikasi
                </span>
                <span class="inline-flex items-center gap-1.5 bg-white border border-brown/15 text-darkbrown text-xs font-medium px-3.5 py-1.5 rounded-full shadow-2xs">
                    <svg class="w-3.5 h-3.5 text-brown" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    100% Bebas Mark-Up
                </span>
                <span class="inline-flex items-center gap-1.5 bg-white border border-brown/15 text-darkbrown text-xs font-medium px-3.5 py-1.5 rounded-full shadow-2xs">
                    <svg class="w-3.5 h-3.5 text-brown" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Pembayaran Bertahap Aman
                </span>
            </div>

            <h1 class="font-serif text-4xl lg:text-5xl text-darkbrown leading-tight tracking-tight max-w-2xl">
                Temukan Paket Pernikahan Tepercaya
            </h1>
            <p class="text-sm lg:text-base text-muted mt-3 max-w-2xl leading-relaxed">
                Katalog kurasi paket dari Wedding Organizer terverifikasi dengan rincian biaya terbuka, legalitas teruji, dan galeri dokumentasi asli tanpa mark-up tersembunyi.
            </p>
        </div>

        <!-- Bar Pencarian Utama + Urutkan + Filter Cepat -->
        <div class="bg-white rounded-3xl p-4 lg:p-5 shadow-[0_8px_30px_-8px_rgba(74,53,37,0.08)] border border-brown/10 mb-8">
            <form method="GET" action="{{ route('pelanggan.katalog') }}" id="catalog-top-search-form" class="flex flex-col lg:flex-row gap-3 items-stretch lg:items-center">
                @foreach($selectedLocations as $loc)
                    <input type="hidden" name="locations[]" value="{{ $loc }}">
                @endforeach
                @foreach($selectedVenueTypes as $vt)
                    <input type="hidden" name="venue_types[]" value="{{ $vt }}">
                @endforeach
                @foreach($selectedCategories as $catId)
                    <input type="hidden" name="categories[]" value="{{ $catId }}">
                @endforeach
                @if(request()->filled('min_price'))<input type="hidden" name="min_price" value="{{ request('min_price') }}">@endif
                @if(request()->filled('max_price'))<input type="hidden" name="max_price" value="{{ request('max_price') }}">@endif
                @if(request()->filled('capacity_tier'))<input type="hidden" name="capacity_tier" value="{{ request('capacity_tier') }}">@endif
                @if(request()->filled('min_rating'))<input type="hidden" name="min_rating" value="{{ request('min_rating') }}">@endif
                @if(request()->boolean('has_catering'))<input type="hidden" name="has_catering" value="1">@endif
                @if(request()->boolean('has_decoration'))<input type="hidden" name="has_decoration" value="1">@endif
                @if(request()->boolean('has_documentation'))<input type="hidden" name="has_documentation" value="1">@endif

                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-brown/60 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari nama paket, nama vendor, konsep acara, atau kota..."
                           class="w-full bg-[#FAF5EF] hover:bg-[#F7EFE6] focus:bg-white rounded-2xl pl-11 pr-4 py-3 text-sm text-darkbrown placeholder:text-muted/80 border border-transparent focus:border-brown/30 outline-none transition-colors">
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <div class="flex items-center gap-2 bg-[#FAF5EF] rounded-2xl px-4 py-2.5 border border-brown/10">
                        <span class="text-[11px] font-bold tracking-wider uppercase text-muted">Urutkan:</span>
                        <select name="sort"
                                onchange="this.form.submit()"
                                class="bg-transparent text-xs font-semibold text-darkbrown outline-none cursor-pointer pr-1">
                            <option value="recommended" @selected(request('sort', 'recommended') === 'recommended')>Rekomendasi Terbaik</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga Termurah</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga Tertinggi</option>
                            <option value="capacity_desc" @selected(request('sort') === 'capacity_desc')>Kapasitas Terbesar</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-5 py-3 rounded-2xl transition-colors">
                        Cari
                    </button>
                </div>
            </form>

            <!-- Filter Cepat -->
            <div class="mt-4 pt-3.5 border-t border-brown/10 flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-bold tracking-wider uppercase text-muted mr-1">Filter Cepat:</span>

                <a href="{{ route('pelanggan.katalog') }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-medium transition-colors {{ !$hasAnyQuickFilter ? 'bg-brown text-white shadow-xs' : 'bg-[#FAF5EF] text-darkbrown hover:bg-peach/70 border border-brown/10' }}">
                    Semua Paket
                </a>

                @foreach($categories as $cat)
                    @php
                        $isCatActive = in_array((int) $cat->id, $selectedCategories, true);
                    @endphp
                    <a href="{{ route('pelanggan.katalog', array_merge(request()->except(['page', 'category', 'categories']), $isCatActive ? [] : ['category' => $cat->id])) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-medium transition-colors {{ $isCatActive ? 'bg-brown text-white shadow-xs' : 'bg-[#FAF5EF] text-darkbrown hover:bg-peach/70 border border-brown/10' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach

                @php
                    $isOutdoorQuick = in_array('outdoor', $selectedVenueTypes, true);
                    $isBudgetQuick = request('max_price') == 50000000;
                    $isRatingQuick = request('min_rating') == 4.5;
                @endphp

                <a href="{{ route('pelanggan.katalog', array_merge(request()->except(['page', 'venue_type', 'venue_types']), $isOutdoorQuick ? [] : ['venue_type' => 'outdoor'])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-medium transition-colors {{ $isOutdoorQuick ? 'bg-brown text-white shadow-xs' : 'bg-[#FAF5EF] text-darkbrown hover:bg-peach/70 border border-brown/10' }}">
                    Intimate Outdoor
                </a>

                <a href="{{ route('pelanggan.katalog', array_merge(request()->except(['page', 'max_price']), $isBudgetQuick ? [] : ['max_price' => 50000000])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-medium transition-colors {{ $isBudgetQuick ? 'bg-brown text-white shadow-xs' : 'bg-[#FAF5EF] text-darkbrown hover:bg-peach/70 border border-brown/10' }}">
                    Budget &lt; Rp 50 Jt
                </a>

                <a href="{{ route('pelanggan.katalog', array_merge(request()->except(['page', 'min_rating']), $isRatingQuick ? [] : ['min_rating' => 4.5])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-medium transition-colors {{ $isRatingQuick ? 'bg-brown text-white shadow-xs' : 'bg-[#FAF5EF] text-darkbrown hover:bg-peach/70 border border-brown/10' }}">
                    ★ Rating 4.5+
                </a>
            </div>
        </div>

        <!-- Konten Utama 2 Kolom (Sidebar Filter + Grid Kartu) -->
        <div class="flex flex-col lg:flex-row gap-7 items-start">

            <!-- Tombol Filter Mobile -->
            <button type="button"
                    id="catalog-mobile-filter-btn"
                    class="lg:hidden w-full flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-brown/15 text-sm font-semibold text-darkbrown shadow-2xs">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-brown" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filter Pencarian
                </span>
                <span class="text-xs text-brown">Buka / Tutup</span>
            </button>

            <!-- Sidebar Filter Kiri -->
            <aside id="catalog-filter-sidebar" class="hidden lg:block w-full lg:w-[275px] shrink-0 bg-white rounded-3xl p-5 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)]">
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-brown/10">
                    <div class="flex items-center gap-2 text-darkbrown font-semibold text-sm">
                        <svg class="w-4 h-4 text-brown" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        <span>Filter Pencarian</span>
                    </div>
                    <a href="{{ route('pelanggan.katalog') }}" class="text-xs font-medium text-muted hover:text-brown transition-colors">Atur Ulang</a>
                </div>

                <form method="GET" action="{{ route('pelanggan.katalog') }}" class="space-y-6">
                    @if(request()->filled('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
                    @if(request()->filled('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                    @if(request()->filled('min_rating'))<input type="hidden" name="min_rating" value="{{ request('min_rating') }}">@endif

                    <!-- Lokasi & Wilayah -->
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-muted mb-3">Lokasi &amp; Wilayah</p>
                        <div class="space-y-2">
                            @forelse($locations as $loc)
                                @php
                                    $locChecked = in_array($loc, $selectedLocations, true);
                                    $locCount = $locationCounts[$loc] ?? 0;
                                @endphp
                                <label class="flex items-center justify-between gap-2 text-xs text-darkbrown cursor-pointer group">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <input type="checkbox"
                                               name="locations[]"
                                               value="{{ $loc }}"
                                               @checked($locChecked)
                                               class="w-4 h-4 rounded border-brown/30 text-brown focus:ring-brown">
                                        <span class="truncate group-hover:text-brown">{{ $loc }}</span>
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full bg-[#FAF5EF] text-[10px] font-semibold text-muted">{{ $locCount }}</span>
                                </label>
                            @empty
                                <p class="text-xs text-muted">Belum ada lokasi tersedia.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Rentang Biaya Paket -->
                    <div class="pt-4 border-t border-brown/10">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-muted">Rentang Biaya</p>
                            <span class="text-[11px] text-darkbrown font-semibold">Rp (IDR)</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div class="bg-[#FAF5EF] rounded-xl p-2.5 border border-brown/10">
                                <label class="block text-[9px] font-bold uppercase tracking-wider text-muted mb-1">Minimal</label>
                                <input type="number"
                                       name="min_price"
                                       value="{{ request('min_price') }}"
                                       min="0"
                                       step="1000000"
                                       placeholder="15000000"
                                       class="w-full bg-transparent text-xs font-bold text-darkbrown outline-none">
                            </div>
                            <div class="bg-[#FAF5EF] rounded-xl p-2.5 border border-brown/10">
                                <label class="block text-[9px] font-bold uppercase tracking-wider text-muted mb-1">Maksimal</label>
                                <input type="number"
                                       name="max_price"
                                       value="{{ request('max_price') }}"
                                       min="0"
                                       step="1000000"
                                       placeholder="85000000"
                                       class="w-full bg-transparent text-xs font-bold text-darkbrown outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Kategori & Tipe Venue -->
                    <div class="pt-4 border-t border-brown/10">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-muted mb-3">Konsep &amp; Kategori</p>
                        <div class="space-y-2 mb-3">
                            @foreach($categories as $cat)
                                <label class="flex items-center gap-2.5 text-xs text-darkbrown cursor-pointer group">
                                    <input type="checkbox"
                                           name="categories[]"
                                           value="{{ $cat->id }}"
                                           @checked(in_array((int) $cat->id, $selectedCategories, true))
                                           class="w-4 h-4 rounded border-brown/30 text-brown focus:ring-brown">
                                    <span class="group-hover:text-brown">{{ $cat->name }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach(['indoor' => 'Indoor', 'outdoor' => 'Outdoor', 'hybrid' => 'Hybrid'] as $vKey => $vLabel)
                                <label class="inline-flex items-center gap-1.5 text-[11px] px-2.5 py-1 rounded-lg border cursor-pointer {{ in_array($vKey, $selectedVenueTypes, true) ? 'bg-peach/60 border-brown text-darkbrown font-semibold' : 'bg-[#FAF5EF] border-brown/10 text-muted' }}">
                                    <input type="checkbox" name="venue_types[]" value="{{ $vKey }}" @checked(in_array($vKey, $selectedVenueTypes, true)) class="w-3.5 h-3.5 rounded text-brown">
                                    <span>{{ $vLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Kapasitas Tamu -->
                    <div class="pt-4 border-t border-brown/10">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-muted mb-3">Kapasitas Tamu</p>
                        @php $capTier = request('capacity_tier', ''); @endphp
                        <div class="space-y-2">
                            @foreach([
                                'intimate' => 'Intimate (< 200 Tamu)',
                                'medium' => 'Medium (200 - 500 Tamu)',
                                'grand' => 'Grand (> 500 Tamu)',
                            ] as $tierKey => $tierLabel)
                                <label class="flex items-center justify-between px-3 py-2 rounded-xl border text-xs cursor-pointer transition-colors {{ $capTier === $tierKey ? 'border-brown bg-[#FDF2EA] text-darkbrown font-semibold' : 'border-brown/15 bg-white text-darkbrown hover:bg-[#FAF5EF]' }}">
                                    <span class="flex items-center gap-2">
                                        <input type="radio"
                                               name="capacity_tier"
                                               value="{{ $tierKey }}"
                                               @checked($capTier === $tierKey)
                                               class="text-brown focus:ring-brown">
                                        <span>{{ $tierLabel }}</span>
                                    </span>
                                    <svg class="w-3.5 h-3.5 text-brown/60 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Layanan Kunci Termasuk -->
                    <div class="pt-4 border-t border-brown/10">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-muted mb-3">Layanan Termasuk</p>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2.5 text-xs text-darkbrown cursor-pointer">
                                <input type="checkbox" name="has_catering" value="1" @checked(request()->boolean('has_catering')) class="w-4 h-4 rounded border-brown/30 text-brown focus:ring-brown">
                                <span>Paket Katering</span>
                            </label>
                            <label class="flex items-center gap-2.5 text-xs text-darkbrown cursor-pointer">
                                <input type="checkbox" name="has_decoration" value="1" @checked(request()->boolean('has_decoration')) class="w-4 h-4 rounded border-brown/30 text-brown focus:ring-brown">
                                <span>Dekorasi Pelaminan</span>
                            </label>
                            <label class="flex items-center gap-2.5 text-xs text-darkbrown cursor-pointer">
                                <input type="checkbox" name="has_documentation" value="1" @checked(request()->boolean('has_documentation')) class="w-4 h-4 rounded border-brown/30 text-brown focus:ring-brown">
                                <span>Dokumentasi Foto &amp; Video</span>
                            </label>
                        </div>
                    </div>

                    <!-- Highlight Box Proteksi -->
                    <div class="bg-[#FDF2EA] rounded-2xl p-4 border border-[#F3DFD1] space-y-2">
                        <div class="flex items-center gap-2 text-xs font-bold text-darkbrown">
                            <svg class="w-4 h-4 text-brown shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>Proteksi Transparansi Sakura</span>
                        </div>
                        <ul class="space-y-1.5 text-[11px] text-darkbrown/80 pl-1">
                            <li class="flex items-center gap-1.5"><span class="text-brown font-bold">✓</span> Vendor Lolos Validasi Admin</li>
                            <li class="flex items-center gap-1.5"><span class="text-brown font-bold">✓</span> Pembayaran Bertahap Terpantau</li>
                            <li class="flex items-center gap-1.5"><span class="text-brown font-bold">✓</span> Kontrak &amp; Rincian Biaya Terkunci</li>
                        </ul>
                    </div>

                    <button type="submit" class="w-full bg-brown hover:bg-darkbrown text-white text-xs font-semibold py-3 rounded-2xl transition-colors shadow-xs">
                        Terapkan Filter ({{ $packages->total() }})
                    </button>
                </form>
            </aside>

            <!-- Area Hasil Kanan -->
            <div class="flex-1 min-w-0 w-full">
                <!-- Bar Status Hasil & Toggle Tampilan -->
                <div class="bg-white rounded-2xl px-5 py-3.5 border border-brown/10 shadow-2xs mb-6 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs sm:text-sm text-muted">
                        Menampilkan <strong class="text-darkbrown">{{ $packages->count() }}</strong> dari <strong class="text-darkbrown">{{ $packages->total() }}</strong> Paket Terverifikasi di <strong class="text-darkbrown">{{ $activeAreaLabel }}</strong>
                    </p>

                    <div class="flex items-center gap-2">
                        <span class="text-xs text-muted">Tampilan:</span>
                        <div class="inline-flex rounded-xl bg-[#FAF5EF] p-1 border border-brown/10">
                            <button type="button"
                                    id="catalog-view-grid-btn"
                                    class="p-1.5 rounded-lg bg-white text-darkbrown shadow-2xs transition-colors"
                                    title="Tampilan Grid"
                                    aria-label="Tampilan Grid">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                            </button>
                            <button type="button"
                                    id="catalog-view-list-btn"
                                    class="p-1.5 rounded-lg text-muted hover:text-darkbrown transition-colors"
                                    title="Tampilan List"
                                    aria-label="Tampilan List">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Grid / List Kartu Paket -->
                <div id="catalog-cards-container" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($packages as $package)
                        <article class="catalog-card bg-white rounded-3xl overflow-hidden border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] hover:shadow-[0_14px_35px_-10px_rgba(74,53,37,0.14)] transition-all flex flex-col">
                            <!-- Media Thumbnail -->
                            <div class="catalog-card-media relative h-56 bg-cream overflow-hidden shrink-0">
                                @if($package->coverThumbnailUrl())
                                    <img src="{{ $package->coverThumbnailUrl() }}"
                                         alt="{{ $package->name }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-peach/40 font-serif text-lg text-darkbrown px-4 text-center">
                                        {{ $package->name }}
                                    </div>
                                @endif

                                <!-- Overlay Gradient -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-black/15 pointer-events-none"></div>

                                <!-- Lokasi Top Right -->
                                <span class="absolute top-3.5 right-3.5 bg-darkbrown/80 backdrop-blur-xs text-white text-[11px] font-medium px-3 py-1 rounded-full">
                                    {{ $package->location }}
                                </span>

                                <!-- Bottom Left Info & Right Rating -->
                                <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between gap-2">
                                    <span class="bg-black/45 backdrop-blur-xs text-white text-[11px] font-medium px-2.5 py-1 rounded-full">
                                        {{ ucfirst($package->venue_type) }} • {{ $package->guest_capacity }} Tamu
                                    </span>
                                    <span class="bg-black/45 backdrop-blur-xs text-white text-[11px] font-semibold px-2.5 py-1 rounded-full">
                                        <span class="text-amber-300">★</span> {{ number_format($package->vendor->rating ?? 0, 1) }} ({{ $package->vendor->review_count ?? 0 }})
                                    </span>
                                </div>
                            </div>

                            <!-- Isi Kartu -->
                            <div class="p-5 flex-1 flex flex-col">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h2 class="font-serif text-xl text-darkbrown leading-snug">{{ $package->name }}</h2>
                                    </div>
                                    <p class="text-xs text-muted mt-0.5">
                                        oleh <a href="{{ route('pelanggan.vendors.show', $package->vendor) }}" class="text-brown font-medium hover:underline">{{ $package->vendor->brand_name }}</a>
                                    </p>
                                    <p class="text-xs text-muted italic line-clamp-2 mt-2">
                                        "{{ $package->description }}"
                                    </p>
                                </div>

                                <!-- Kotak Harga Soft Peach -->
                                <div class="bg-[#FDF2EA] rounded-2xl p-3.5 my-4 border border-[#F3DFD1]">
                                    <div class="flex items-baseline justify-between gap-2">
                                        <span class="text-[11px] text-muted font-medium">Paket Mulai Dari</span>
                                        <span class="text-lg font-bold text-darkbrown">Rp {{ number_format($package->base_price, 0, ',', '.') }}</span>
                                    </div>
                                    <p class="text-[11px] text-muted mt-1 leading-snug">
                                        *{{ $package->duration_hours }} jam layanan • {{ $package->category?->name ?? 'Paket Wedding Terkurasi' }} tanpa mark-up tersembunyi.
                                    </p>
                                </div>

                                <!-- Tag Fitur -->
                                <div class="flex flex-wrap gap-1.5 mb-5">
                                    @if($package->has_catering)
                                        <span class="bg-[#FBF0E8] text-[#7A543E] text-[11px] font-medium px-2.5 py-1 rounded-lg">Katering</span>
                                    @endif
                                    @if($package->has_decoration)
                                        <span class="bg-[#FBF0E8] text-[#7A543E] text-[11px] font-medium px-2.5 py-1 rounded-lg">Dekorasi</span>
                                    @endif
                                    @if($package->has_documentation)
                                        <span class="bg-[#FBF0E8] text-[#7A543E] text-[11px] font-medium px-2.5 py-1 rounded-lg">Dokumentasi</span>
                                    @endif
                                    @foreach($package->facilities->take(2) as $facility)
                                        <span class="bg-[#FBF0E8] text-[#7A543E] text-[11px] font-medium px-2.5 py-1 rounded-lg">{{ $facility->name }}</span>
                                    @endforeach
                                    @if($package->images->count() > 0)
                                        <span class="bg-[#FBF0E8] text-[#7A543E] text-[11px] font-medium px-2.5 py-1 rounded-lg">{{ $package->images->count() }} Foto Galeri</span>
                                    @endif
                                </div>

                                <!-- Tombol Aksi Ganda -->
                                <div class="grid grid-cols-2 gap-2.5 mt-auto">
                                    <a href="{{ route('pelanggan.pembanding', ['package_a' => $package->id]) }}"
                                       class="bg-[#FBECE2] hover:bg-[#F5DCCB] text-darkbrown text-xs font-semibold py-2.5 px-3 rounded-xl text-center transition-colors inline-flex items-center justify-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                        </svg>
                                        <span>Bandingkan</span>
                                    </a>
                                    <a href="{{ route('pelanggan.paket.show', $package) }}"
                                       class="bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs font-semibold py-2.5 px-3 rounded-xl text-center transition-colors">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full bg-white rounded-3xl p-12 text-center border border-dashed border-brown/25">
                            <p class="font-serif text-xl text-darkbrown mb-1">Tidak Ada Paket yang Cocok</p>
                            <p class="text-muted text-sm mb-5">Coba kurangi filter lokasi, naikkan batas bujet, atau lihat semua paket tersedia.</p>
                            <a href="{{ route('pelanggan.katalog') }}" class="inline-block bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-6 py-2.5 rounded-xl transition-colors">
                                Reset Semua Filter
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination Bergaya Katalog -->
                @if($packages->hasPages())
                    <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
                        @if($packages->onFirstPage())
                            <span class="px-4 py-2 rounded-xl bg-white/60 border border-brown/10 text-xs font-medium text-muted/60 cursor-not-allowed">&larr; Sebelumnya</span>
                        @else
                            <a href="{{ $packages->previousPageUrl() }}" class="px-4 py-2 rounded-xl bg-white border border-brown/15 text-xs font-semibold text-darkbrown hover:bg-[#FAF5EF] transition-colors shadow-2xs">&larr; Sebelumnya</a>
                        @endif

                        <div class="flex items-center gap-1.5">
                            @for($page = 1; $page <= $packages->lastPage(); $page++)
                                <a href="{{ $packages->url($page) }}"
                                   class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-semibold transition-colors {{ $page === $packages->currentPage() ? 'bg-brown text-white shadow-xs' : 'bg-white border border-brown/15 text-darkbrown hover:bg-[#FAF5EF]' }}">
                                    {{ $page }}
                                </a>
                            @endfor
                        </div>

                        @if($packages->hasMorePages())
                            <a href="{{ $packages->nextPageUrl() }}" class="px-4 py-2 rounded-xl bg-white border border-brown/15 text-xs font-semibold text-darkbrown hover:bg-[#FAF5EF] transition-colors shadow-2xs">Berikutnya &rarr;</a>
                        @else
                            <span class="px-4 py-2 rounded-xl bg-white/60 border border-brown/10 text-xs font-medium text-muted/60 cursor-not-allowed">Berikutnya &rarr;</span>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Banner CTA Kalkulator Anggaran Cerdas -->
        <div class="mt-14 rounded-3xl bg-gradient-to-r from-[#FDF2EA] via-[#F9E8DC] to-[#F3DCCD] p-7 sm:p-10 border border-[#ECD2C0] shadow-xs">
            <span class="inline-flex items-center gap-1.5 bg-white/90 text-darkbrown text-[11px] font-semibold px-3 py-1 rounded-full border border-brown/10 mb-4">
                <svg class="w-3.5 h-3.5 text-brown" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Simulasi Finansial Mandiri
            </span>
            <h2 class="font-serif text-2xl sm:text-3xl text-darkbrown leading-snug max-w-2xl">
                Belum Tahu Rentang Bujet yang Pas? Coba Kalkulator Anggaran Cerdas Kami
            </h2>
            <p class="text-sm text-darkbrown/75 mt-2.5 max-w-2xl leading-relaxed">
                Hitung estimasi alokasi biaya konsumsi, dekorasi, dokumentasi, dan jasa organizer sesuai jumlah tamu serta konsep pernikahan Anda tanpa risiko overbudget.
            </p>
            <div class="mt-6">
                <a href="{{ route('pelanggan.kalkulator') }}"
                   class="inline-flex items-center gap-2 bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs sm:text-sm font-semibold px-6 py-3 rounded-2xl transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>Buka Kalkulator Anggaran</span>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var filterBtn = document.getElementById('catalog-mobile-filter-btn');
    var filterSidebar = document.getElementById('catalog-filter-sidebar');
    if (filterBtn && filterSidebar) {
        filterBtn.addEventListener('click', function () {
            filterSidebar.classList.toggle('hidden');
        });
    }

    var container = document.getElementById('catalog-cards-container');
    var gridBtn = document.getElementById('catalog-view-grid-btn');
    var listBtn = document.getElementById('catalog-view-list-btn');

    function setViewMode(mode) {
        if (!container || !gridBtn || !listBtn) return;
        var isList = mode === 'list';

        container.classList.toggle('md:grid-cols-2', !isList);
        container.classList.toggle('grid-cols-1', true);

        container.querySelectorAll('.catalog-card').forEach(function (card) {
            card.classList.toggle('md:flex-row', isList);
            var media = card.querySelector('.catalog-card-media');
            if (media) {
                media.classList.toggle('md:w-72', isList);
                media.classList.toggle('md:h-auto', isList);
                media.classList.toggle('h-56', !isList);
            }
        });

        gridBtn.classList.toggle('bg-white', !isList);
        gridBtn.classList.toggle('text-darkbrown', !isList);
        gridBtn.classList.toggle('shadow-2xs', !isList);
        gridBtn.classList.toggle('text-muted', isList);

        listBtn.classList.toggle('bg-white', isList);
        listBtn.classList.toggle('text-darkbrown', isList);
        listBtn.classList.toggle('shadow-2xs', isList);
        listBtn.classList.toggle('text-muted', !isList);

        localStorage.setItem('sakura_catalog_view', mode);
    }

    if (gridBtn && listBtn) {
        gridBtn.addEventListener('click', function () { setViewMode('grid'); });
        listBtn.addEventListener('click', function () { setViewMode('list'); });

        var saved = localStorage.getItem('sakura_catalog_view');
        if (saved === 'list') {
            setViewMode('list');
        }
    }
});
</script>
@endsection
