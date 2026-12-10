@extends('layouts.public')

@section('title', 'Katalog Vendor Terkurasi - Sakura')

@section('content')
@php
    $resolveVendorPreview = function ($vendor) {
        if ($vendor->coverBannerUrl()) {
            return $vendor->coverBannerUrl();
        }
        $firstAlbum = $vendor->portfolios->first();
        if ($firstAlbum && $firstAlbum->coverThumbnailUrl()) {
            return $firstAlbum->coverThumbnailUrl();
        }
        $firstPkg = $vendor->packages->first();
        if ($firstPkg && $firstPkg->coverThumbnailUrl()) {
            return $firstPkg->coverThumbnailUrl();
        }
        return $vendor->logoUrl();
    };
@endphp

<div class="bg-gradient-to-b from-[#FAF3EC] via-[#FAF6F1] to-[#FCF9F6] min-h-screen py-8 lg:py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">

        <!-- Breadcrumb & Heading -->
        <div class="mb-7">
            <nav class="text-xs text-muted mb-3 flex items-center gap-1.5" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-brown transition-colors">Beranda</a>
                <span>/</span>
                <span class="text-darkbrown font-medium">Katalog Vendor</span>
            </nav>

            <h1 class="font-serif text-4xl lg:text-5xl text-darkbrown tracking-tight">Katalog Vendor Terkurasi</h1>
            <p class="text-sm lg:text-base text-muted mt-2 max-w-2xl leading-relaxed">
                Temukan mitra Wedding Organizer terverifikasi dengan transparansi biaya 0% mark-up dan perlindungan pembayaran bertahap.
            </p>
        </div>

        <!-- Bar Filter & Pencarian Horizontal -->
        <div class="bg-white rounded-3xl p-5 lg:p-6 shadow-[0_8px_30px_-8px_rgba(74,53,37,0.08)] border border-brown/10 mb-9">
            <form method="GET" action="{{ route('pelanggan.vendors') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
                    <div class="lg:col-span-4">
                        <label class="block text-[11px] font-semibold text-darkbrown mb-1.5">Cari Vendor atau Kota</label>
                        <div class="relative">
                            <svg class="w-4 h-4 text-brown/60 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text"
                                   name="q"
                                   value="{{ request('q') }}"
                                   placeholder="Ketik nama WO atau kota..."
                                   class="w-full bg-[#FCF9F6] hover:bg-[#FAF5EF] focus:bg-white rounded-xl pl-10 pr-3.5 py-2.5 text-sm text-darkbrown border border-brown/15 focus:border-brown outline-none transition-colors">
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-semibold text-darkbrown mb-1.5">Lokasi</label>
                        <select name="city"
                                onchange="this.form.submit()"
                                class="w-full bg-[#FCF9F6] rounded-xl px-3 py-2.5 text-sm text-darkbrown border border-brown/15 focus:border-brown outline-none cursor-pointer">
                            <option value="">Semua Lokasi</option>
                            @foreach($cityOptions as $cityOption)
                                <option value="{{ $cityOption }}" @selected(request('city') === $cityOption)>{{ $cityOption }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-semibold text-darkbrown mb-1.5">Konsep</label>
                        <select name="concept"
                                onchange="this.form.submit()"
                                class="w-full bg-[#FCF9F6] rounded-xl px-3 py-2.5 text-sm text-darkbrown border border-brown/15 focus:border-brown outline-none cursor-pointer">
                            <option value="">Semua Konsep</option>
                            <option value="indoor" @selected(request('concept') === 'indoor')>Indoor</option>
                            <option value="outdoor" @selected(request('concept') === 'outdoor')>Outdoor</option>
                            <option value="hybrid" @selected(request('concept') === 'hybrid')>Hybrid</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-semibold text-darkbrown mb-1.5">Rentang Anggaran</label>
                        <select name="budget"
                                onchange="this.form.submit()"
                                class="w-full bg-[#FCF9F6] rounded-xl px-3 py-2.5 text-sm text-darkbrown border border-brown/15 focus:border-brown outline-none cursor-pointer">
                            <option value="">Semua Harga</option>
                            <option value="under_40" @selected(request('budget') === 'under_40')>&lt; Rp 40 Jt</option>
                            <option value="40_70" @selected(request('budget') === '40_70')>Rp 40 – 70 Jt</option>
                            <option value="above_70" @selected(request('budget') === 'above_70')>&gt; Rp 70 Jt</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-semibold text-darkbrown mb-1.5">Urutkan</label>
                        <div class="flex gap-2">
                            <select name="sort"
                                    onchange="this.form.submit()"
                                    class="flex-1 min-w-0 bg-[#FCF9F6] rounded-xl px-3 py-2.5 text-sm text-darkbrown border border-brown/15 focus:border-brown outline-none cursor-pointer">
                                <option value="popular" @selected(request('sort', 'popular') === 'popular')>Terpopuler</option>
                                <option value="rating" @selected(request('sort') === 'rating')>Rating Tertinggi</option>
                                <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga Terendah</option>
                                <option value="packages_desc" @selected(request('sort') === 'packages_desc')>Paket Terbanyak</option>
                            </select>
                            <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-3.5 rounded-xl transition-colors shrink-0">
                                Cari
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="mt-4 pt-3.5 border-t border-brown/10 flex flex-wrap items-center justify-between gap-3 text-xs">
                <p class="text-muted">
                    Menampilkan <strong class="text-darkbrown">{{ $vendors->count() }}</strong> dari <strong class="text-darkbrown">{{ $totalApprovedVendors }}</strong> Vendor Terverifikasi
                </p>
                <a href="{{ route('pelanggan.vendors') }}" class="font-medium text-muted hover:text-brown underline underline-offset-4 transition-colors">
                    Atur Ulang Filter
                </a>
            </div>
        </div>

        <!-- VENDOR TERATAS (Spotlight Detail Lengkap) -->
        @if($featuredVendor)
            @php
                $featuredPreview = $resolveVendorPreview($featuredVendor);
                $featuredMinPrice = $featuredVendor->min_package_price;
                $featuredFirstPackage = $featuredVendor->packages->first();
            @endphp
            <section class="mb-10 bg-white rounded-3xl p-5 lg:p-7 shadow-[0_12px_36px_-10px_rgba(74,53,37,0.1)] border border-brown/15">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-center">
                    <!-- Foto / Studio Kiri -->
                    <div class="lg:col-span-4 relative pb-4 lg:pb-0">
                        <div class="relative h-72 sm:h-80 rounded-2xl overflow-hidden bg-cream border border-brown/10">
                            @if($featuredPreview)
                                <img src="{{ $featuredPreview }}"
                                     alt="{{ $featuredVendor->brand_name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-peach to-cream">
                                    <span class="font-serif text-4xl font-bold text-brown">{{ strtoupper(mb_substr($featuredVendor->brand_name, 0, 2)) }}</span>
                                </div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>

                            <div class="absolute bottom-5 left-4 right-14 text-white">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-white/80">Studio &amp; Kurator WO</p>
                                <p class="font-serif text-base sm:text-lg leading-snug truncate">{{ $featuredVendor->address ?? 'Indonesia' }}</p>
                            </div>

                            @if($featuredVendor->logoUrl())
                                <img src="{{ $featuredVendor->logoUrl() }}"
                                     alt="Logo {{ $featuredVendor->brand_name }}"
                                     class="absolute bottom-4 right-4 w-10 h-10 rounded-full object-cover border-2 border-white shadow-md bg-white">
                            @endif
                        </div>

                        <div class="inline-flex items-center gap-1.5 bg-[#FBECE2] text-darkbrown text-[11px] font-semibold px-3.5 py-1.5 rounded-full border border-[#EDD3C2] shadow-sm -mt-4 ml-4 relative z-10">
                            <svg class="w-3.5 h-3.5 text-brown shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>Vendor Terkurasi &amp; Terverifikasi</span>
                        </div>
                    </div>

                    <!-- Penjelasan Lengkap Kanan -->
                    <div class="lg:col-span-8 space-y-4">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="bg-[#FBECE2] text-[#7A543E] text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">
                                Vendor Rekomendasi Teratas
                            </span>
                            <span class="text-xs font-semibold text-darkbrown inline-flex items-center gap-1">
                                <span class="text-amber-500">★</span>
                                {{ number_format($featuredVendor->rating ?? 0, 1) }}
                                <span class="text-muted font-normal">({{ $featuredVendor->review_count ?? 0 }} Ulasan Asli Pengantin)</span>
                            </span>
                        </div>

                        <div>
                            <h2 class="font-serif text-3xl sm:text-4xl text-darkbrown leading-tight">{{ $featuredVendor->brand_name }}</h2>
                            <p class="text-sm font-medium text-brown mt-1">
                                {{ $featuredVendor->address ?? 'Mitra Wedding Organizer Resmi Sakura' }}
                                {{ $featuredVendor->social_media ? '• ' . $featuredVendor->social_media : '' }}
                            </p>
                        </div>

                        <p class="text-sm text-muted leading-relaxed">
                            {{ $featuredVendor->description ?? 'Mitra Wedding Organizer terverifikasi dengan kurasi layanan lengkap, portofolio acara nyata, serta kontrak dan rincian biaya transparan tanpa biaya tersembunyi.' }}
                        </p>

                        <!-- 4 Kotak Statistik Vendor Teratas -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-1">
                            <div class="bg-[#FDF2EA] rounded-2xl p-3.5 border border-[#F3DFD1]">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Paket Aktif</p>
                                <p class="font-serif text-xl font-bold text-darkbrown mt-1">{{ $featuredVendor->packages_count ?? 0 }} Paket</p>
                                <p class="text-[11px] text-muted mt-0.5">Siap Konsultasi</p>
                            </div>
                            <div class="bg-[#FDF2EA] rounded-2xl p-3.5 border border-[#F3DFD1]">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Portofolio</p>
                                <p class="font-serif text-xl font-bold text-darkbrown mt-1">{{ $featuredVendor->portfolios_count ?? 0 }} Album</p>
                                <p class="text-[11px] text-muted mt-0.5">Dokumentasi Nyata</p>
                            </div>
                            <div class="bg-[#FDF2EA] rounded-2xl p-3.5 border border-[#F3DFD1]">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Mulai Dari</p>
                                <p class="font-serif text-xl font-bold text-darkbrown mt-1">
                                    {{ $featuredMinPrice ? 'Rp ' . number_format($featuredMinPrice / 1000000, 1, ',', '.') . ' Jt' : 'Custom' }}
                                </p>
                                <p class="text-[11px] text-muted mt-0.5">0% Biaya Tersembunyi</p>
                            </div>
                            <div class="bg-[#FDF2EA] rounded-2xl p-3.5 border border-[#F3DFD1]">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Kepuasan Klien</p>
                                <p class="font-serif text-xl font-bold text-darkbrown mt-1">★ {{ number_format($featuredVendor->rating ?? 0, 1) }}</p>
                                <p class="text-[11px] text-muted mt-0.5">{{ $featuredVendor->review_count ?? 0 }} Ulasan Pelanggan</p>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-brown/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 text-xs text-muted">
                                <span class="w-8 h-8 rounded-full bg-[#FDF2EA] border border-[#F3DFD1] flex items-center justify-center text-brown shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-semibold text-darkbrown">{{ $featuredVendor->bank_account_holder ?: $featuredVendor->brand_name }}</p>
                                    <p class="text-[11px]">
                                        {{ $featuredVendor->nib ? 'NIB: ' . $featuredVendor->nib . ' • ' : '' }}Terverifikasi Resmi Admin Sakura
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5 shrink-0">
                                @if($featuredFirstPackage)
                                    <a href="{{ route('pelanggan.pembanding', ['package_a' => $featuredFirstPackage->id]) }}"
                                       class="bg-[#FAF5EF] hover:bg-peach/60 border border-brown/20 text-darkbrown text-xs font-semibold px-4 py-2.5 rounded-xl transition-colors">
                                        Bandingkan Paket
                                    </a>
                                @endif
                                <a href="{{ route('pelanggan.vendors.show', $featuredVendor) }}"
                                   class="bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition-colors shadow-xs">
                                    Lihat Profil &amp; Portofolio →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- DAFTAR VENDOR (Grid 3 Kolom) -->
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-serif text-2xl text-darkbrown">Daftar Mitra Vendor</h2>
            <span class="text-xs text-muted">{{ $vendors->total() }} Mitra Terverifikasi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($vendors as $vendor)
                @php
                    $cardPreview = $resolveVendorPreview($vendor);
                    $minPrice = $vendor->min_package_price;
                    $firstPackage = $vendor->packages->first();
                    $venueTags = $vendor->packages->pluck('venue_type')->filter()->unique()->take(2);
                @endphp
                <article class="bg-white rounded-3xl overflow-hidden border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] hover:shadow-[0_14px_35px_-10px_rgba(74,53,37,0.14)] transition-all flex flex-col justify-between">
                    <div>
                        <!-- Foto Kartu Vendor -->
                        <div class="relative h-52 bg-cream overflow-hidden">
                            @if($cardPreview)
                                <img src="{{ $cardPreview }}"
                                     alt="{{ $vendor->brand_name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-peach/70 to-cream font-serif text-3xl font-bold text-brown">
                                    {{ strtoupper(mb_substr($vendor->brand_name, 0, 2)) }}
                                </div>
                            @endif

                            <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1 bg-white/95 text-darkbrown text-[11px] font-semibold px-2.5 py-1 rounded-full shadow-xs">
                                <svg class="w-3.5 h-3.5 text-brown" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Terverifikasi
                            </span>

                            @if($vendor->logoUrl())
                                <img src="{{ $vendor->logoUrl() }}"
                                     alt="Logo {{ $vendor->brand_name }}"
                                     loading="lazy"
                                     class="absolute bottom-3 right-3 w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm bg-white">
                            @endif
                        </div>

                        <!-- Konten Kartu -->
                        <div class="p-5">
                            <h3 class="font-serif text-xl text-darkbrown leading-snug">{{ $vendor->brand_name }}</h3>
                            <p class="text-xs text-muted mt-1 flex items-center gap-1 truncate">
                                <svg class="w-3.5 h-3.5 text-brown/70 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="truncate">{{ $vendor->address ?? 'Indonesia' }}</span>
                            </p>

                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach($venueTags as $vTag)
                                    <span class="bg-[#FAF5EF] text-[#7A543E] text-[11px] font-medium px-2.5 py-0.5 rounded-lg border border-brown/10">
                                        {{ ucfirst($vTag) }}
                                    </span>
                                @endforeach
                                <span class="bg-[#FAF5EF] text-[#7A543E] text-[11px] font-medium px-2.5 py-0.5 rounded-lg border border-brown/10">
                                    {{ $vendor->packages_count ?? 0 }} Paket
                                </span>
                                <span class="bg-[#FAF5EF] text-[#7A543E] text-[11px] font-medium px-2.5 py-0.5 rounded-lg border border-brown/10">
                                    {{ $vendor->portfolios_count ?? 0 }} Portofolio
                                </span>
                            </div>

                            <div class="mt-4 pt-3.5 border-t border-brown/10 flex items-center justify-between text-xs">
                                <span class="font-semibold text-darkbrown">
                                    {{ number_format($vendor->rating ?? 0, 1) }} <span class="text-amber-500">★</span>
                                    <span class="text-muted font-normal">({{ $vendor->review_count ?? 0 }} ulasan)</span>
                                </span>
                                <span class="font-bold text-darkbrown">
                                    {{ $minPrice ? 'Mulai Rp ' . number_format($minPrice, 0, ',', '.') : 'Konsultasi Custom' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 pb-5 grid grid-cols-2 gap-2.5">
                        <a href="{{ route('pelanggan.vendors.show', $vendor) }}"
                           class="bg-[#7D5E46] hover:bg-[#4A3525] text-white text-xs font-semibold py-2.5 px-3 rounded-xl text-center transition-colors">
                            Lihat Profil
                        </a>
                        @if($firstPackage)
                            <a href="{{ route('pelanggan.pembanding', ['package_a' => $firstPackage->id]) }}"
                               class="bg-white hover:bg-[#FAF5EF] border border-brown/20 text-darkbrown text-xs font-semibold py-2.5 px-3 rounded-xl text-center transition-colors">
                                Bandingkan
                            </a>
                        @else
                            <a href="{{ route('pelanggan.vendors.show', $vendor) }}"
                               class="bg-white hover:bg-[#FAF5EF] border border-brown/20 text-darkbrown text-xs font-semibold py-2.5 px-3 rounded-xl text-center transition-colors">
                                Portofolio
                            </a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white rounded-3xl p-12 text-center border border-dashed border-brown/25">
                    <p class="font-serif text-xl text-darkbrown mb-1">Tidak Ada Vendor Terverifikasi yang Cocok</p>
                    <p class="text-muted text-sm mb-5">Coba ubah kata kunci pencarian atau atur ulang filter lokasi dan konsep.</p>
                    <a href="{{ route('pelanggan.vendors') }}" class="inline-block bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-6 py-2.5 rounded-xl transition-colors">
                        Atur Ulang Filter
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($vendors->hasPages())
            <div class="mt-9 flex justify-center items-center gap-1.5">
                @if($vendors->onFirstPage())
                    <span class="w-9 h-9 rounded-xl bg-white/60 border border-brown/10 text-muted/50 flex items-center justify-center text-xs cursor-not-allowed">&lsaquo;</span>
                @else
                    <a href="{{ $vendors->previousPageUrl() }}" class="w-9 h-9 rounded-xl bg-white border border-brown/15 text-darkbrown hover:bg-[#FAF5EF] flex items-center justify-center text-xs font-semibold">&lsaquo;</a>
                @endif

                @for($page = 1; $page <= $vendors->lastPage(); $page++)
                    <a href="{{ $vendors->url($page) }}"
                       class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-semibold transition-colors {{ $page === $vendors->currentPage() ? 'bg-[#7D5E46] text-white shadow-xs' : 'bg-white border border-brown/15 text-darkbrown hover:bg-[#FAF5EF]' }}">
                        {{ $page }}
                    </a>
                @endfor

                @if($vendors->hasMorePages())
                    <a href="{{ $vendors->nextPageUrl() }}" class="w-9 h-9 rounded-xl bg-white border border-brown/15 text-darkbrown hover:bg-[#FAF5EF] flex items-center justify-center text-xs font-semibold">&rsaquo;</a>
                @else
                    <span class="w-9 h-9 rounded-xl bg-white/60 border border-brown/10 text-muted/50 flex items-center justify-center text-xs cursor-not-allowed">&rsaquo;</span>
                @endif
            </div>
        @endif

        <!-- Banner CTA Konsep Impian -->
        <div class="mt-14 rounded-3xl bg-gradient-to-r from-[#FDF2EA] via-[#F9E8DC] to-[#F3DCCD] p-7 sm:p-10 border border-[#ECD2C0] shadow-xs">
            <span class="inline-flex items-center gap-1.5 bg-white/90 text-darkbrown text-[11px] font-semibold px-3 py-1 rounded-full border border-brown/10 mb-4">
                <svg class="w-3.5 h-3.5 text-brown" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                </svg>
                Kurasi Konsep &amp; Simulasi Anggaran
            </span>
            <h2 class="font-serif text-2xl sm:text-3xl text-darkbrown leading-snug max-w-2xl">
                Punya Konsep Impian Sendiri?
            </h2>
            <p class="text-sm text-darkbrown/75 mt-2.5 max-w-2xl leading-relaxed">
                Hitung estimasi anggaran acara sesuai konsep impian Anda atau eksplorasi galeri inspirasi Sakura untuk memetakan vendor terbaik tanpa mark-up tersembunyi.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('pelanggan.kalkulator') }}"
                   class="inline-flex items-center gap-2 bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs sm:text-sm font-semibold px-6 py-3 rounded-2xl transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>Hitung Estimasi Biaya Konsep Ini</span>
                </a>
                <a href="{{ route('pelanggan.inspirasi.index') }}"
                   class="inline-flex items-center gap-2 bg-white hover:bg-[#FAF5EF] border border-brown/20 text-darkbrown text-xs sm:text-sm font-semibold px-5 py-3 rounded-2xl transition-colors">
                    Lihat Galeri Inspirasi →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
