@extends('layouts.public')

@section('title', 'Galeri Konsep & Inspirasi Sakral - Sakura')

@section('content')
@php
    $activeTheme = request('theme');
    $activePalette = request('palette');
@endphp

<div class="bg-gradient-to-b from-[#FAF3EC] via-[#FAF6F1] to-[#FCF9F6] min-h-screen py-8 lg:py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">

        <!-- Hero & Filter Tema + Palet Suasana -->
        <div class="mb-9">
            <h1 class="font-serif text-4xl lg:text-5xl text-darkbrown tracking-tight">
                Galeri Konsep &amp; Inspirasi Sakral
            </h1>
            <p class="text-sm lg:text-base text-muted mt-2.5 max-w-2xl leading-relaxed">
                Jelajahi palet warna, dekorasi pelaminan, busana adat, dan aransemen pernikahan nyata yang terkurasi oleh kurator Sakura.
            </p>

            <!-- Filter Tema (Pill Bar) -->
            <div class="mt-6 flex flex-wrap items-center gap-2.5">
                <a href="{{ route('pelanggan.inspirasi.index', array_filter(['palette' => $activePalette])) }}"
                   class="px-4 py-2 rounded-full text-xs font-semibold transition-colors {{ !$activeTheme ? 'bg-[#6F533D] text-white shadow-xs' : 'bg-[#FBECE2] text-darkbrown hover:bg-[#F5DCCB]' }}">
                    Semua Inspirasi
                </a>
                @foreach($themes as $theme)
                    @php $isThemeActive = $activeTheme === $theme; @endphp
                    <a href="{{ route('pelanggan.inspirasi.index', array_filter(['theme' => $isThemeActive ? null : $theme, 'palette' => $activePalette])) }}"
                       class="px-4 py-2 rounded-full text-xs font-medium transition-colors {{ $isThemeActive ? 'bg-[#6F533D] text-white font-semibold shadow-xs' : 'bg-[#FBECE2] text-darkbrown hover:bg-[#F5DCCB]' }}">
                        {{ $theme }}
                    </a>
                @endforeach
            </div>

            <!-- Filter Palet Suasana (Color Palette Dots) -->
            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-bold tracking-wider uppercase text-muted mr-1">Palet Suasana:</span>
                @foreach($palettes as $paletteName => $colors)
                    @php $isPaletteActive = $activePalette === $paletteName; @endphp
                    <a href="{{ route('pelanggan.inspirasi.index', array_filter(['theme' => $activeTheme, 'palette' => $isPaletteActive ? null : $paletteName])) }}"
                       class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs transition-colors border {{ $isPaletteActive ? 'bg-white border-brown text-darkbrown font-semibold shadow-xs ring-2 ring-brown/20' : 'bg-white/90 border-brown/15 text-darkbrown/85 hover:border-brown/40 hover:bg-white' }}">
                        <span class="flex items-center -space-x-1">
                            @foreach(array_slice($colors, 0, 2) as $hex)
                                <span class="w-3.5 h-3.5 rounded-full border border-white shadow-2xs" style="background-color: {{ $hex }}"></span>
                            @endforeach
                        </span>
                        <span>{{ $paletteName }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Featured Inspirasi Teratas (Horizontal Spotlight Card) -->
        @if($featured)
            @php
                $featuredColors = $featured->paletteColors();
                $featuredCurator = $featured->curator_name ?: ($featured->creator?->name ?? 'Kurator Sakura');
            @endphp
            <section class="mb-9 bg-white rounded-3xl overflow-hidden shadow-[0_12px_36px_-10px_rgba(74,53,37,0.1)] border border-brown/10">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <!-- Foto Spotlight Kiri -->
                    <div class="lg:col-span-7 relative min-h-[280px] sm:min-h-[360px] bg-cream overflow-hidden">
                        @if($featured->coverUrl())
                            <img src="{{ $featured->coverUrl() }}"
                                 alt="{{ $featured->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-peach/40 font-serif text-2xl text-darkbrown px-6 text-center">
                                {{ $featured->title }}
                            </div>
                        @endif
                        <span class="absolute top-4 left-4 bg-white/95 text-darkbrown text-xs font-semibold px-3.5 py-1.5 rounded-full shadow-xs">
                            {{ $featured->theme }}
                        </span>
                    </div>

                    <!-- Detail Konsep Kanan -->
                    <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <span class="text-[11px] font-bold uppercase tracking-widest text-muted">
                                    {{ $featured->category_label ?: 'Kurasi Konsep Unggulan' }}
                                </span>
                                <a href="{{ route('pelanggan.inspirasi.show', $featured) }}"
                                   class="w-8 h-8 rounded-full bg-[#FDF2EA] hover:bg-peach text-brown flex items-center justify-center transition-colors"
                                   title="Lihat Detail Konsep">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                    </svg>
                                </a>
                            </div>

                            <h2 class="font-serif text-2xl sm:text-3xl text-darkbrown leading-snug mb-3">
                                {{ $featured->title }}
                            </h2>
                            <p class="text-sm text-muted leading-relaxed line-clamp-4">
                                {{ $featured->content }}
                            </p>
                        </div>

                        <div class="mt-6 space-y-4">
                            <div class="border-t border-brown/10 pt-4 space-y-2.5 text-xs">
                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-muted">Palet Warna Utama</span>
                                    <div class="flex items-center gap-2">
                                        @if($featured->palette_name)
                                            <span class="text-[11px] text-darkbrown/75 hidden sm:inline">{{ $featured->palette_name }}</span>
                                        @endif
                                        <span class="flex items-center gap-1.5">
                                            @foreach($featuredColors as $hex)
                                                <span class="w-4 h-4 rounded-full border border-brown/20 shadow-2xs" style="background-color: {{ $hex }}" title="{{ $hex }}"></span>
                                            @endforeach
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-muted">Kurator &amp; Vendor</span>
                                    <span class="font-semibold text-darkbrown text-right">{{ $featuredCurator }}</span>
                                </div>
                                <div class="flex items-baseline justify-between gap-4">
                                    <span class="text-muted">Estimasi Biaya Paket</span>
                                    <span class="font-serif text-lg sm:text-xl font-bold text-darkbrown text-right">
                                        {{ $featured->estimated_budget ?: 'Sesuai Kebutuhan' }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5 pt-1">
                                <a href="{{ route('pelanggan.inspirasi.show', $featured) }}"
                                   class="flex-1 bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs font-semibold py-3 px-4 rounded-xl text-center transition-colors shadow-xs">
                                    Lihat Detail Konsep
                                </a>
                                <a href="{{ route('pelanggan.katalog', ['q' => $featured->theme]) }}"
                                   class="bg-[#FDF2EA] hover:bg-[#F5DCCB] border border-[#EED5C4] text-darkbrown text-xs font-semibold py-3 px-4 rounded-xl inline-flex items-center gap-1.5 transition-colors shrink-0">
                                    <span>Cari Paket</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @else
            <div class="bg-white rounded-3xl p-12 text-center border border-dashed border-brown/25 mb-9">
                <p class="font-serif text-xl text-darkbrown mb-1">Belum Ada Inspirasi yang Cocok</p>
                <p class="text-sm text-muted mb-5">Coba pilih tema atau palet suasana lainnya untuk melihat kurasi konsep.</p>
                <a href="{{ route('pelanggan.inspirasi.index') }}" class="inline-block bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-6 py-2.5 rounded-xl">
                    Lihat Semua Inspirasi
                </a>
            </div>
        @endif

        <!-- Grid Kartu Inspirasi 3 Kolom -->
        @if($gridInspirations->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($gridInspirations as $item)
                    @php
                        $itemColors = $item->paletteColors();
                        $itemCurator = $item->curator_name ?: ($item->creator?->name ?? 'Kurator Sakura');
                    @endphp
                    <article class="bg-white rounded-3xl overflow-hidden border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] hover:shadow-[0_14px_35px_-10px_rgba(74,53,37,0.14)] transition-all flex flex-col">
                        <!-- Gambar Portrait dengan Overlay Judul -->
                        <a href="{{ route('pelanggan.inspirasi.show', $item) }}" class="relative h-80 bg-cream overflow-hidden group block">
                            @if($item->coverUrl())
                                <img src="{{ $item->coverUrl() }}"
                                     alt="{{ $item->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-peach/40 font-serif text-xl text-darkbrown px-5 text-center">
                                    {{ $item->title }}
                                </div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-black/10"></div>

                            <span class="absolute top-3.5 left-3.5 bg-white/95 text-darkbrown text-[11px] font-semibold px-3 py-1 rounded-full shadow-2xs">
                                {{ $item->theme }}
                            </span>
                            <span class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-white/90 text-darkbrown flex items-center justify-center shadow-2xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                            </span>

                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-white/80 mb-1">
                                    {{ $item->category_label ?: $item->theme }}
                                </p>
                                <h3 class="font-serif text-xl leading-snug line-clamp-2">{{ $item->title }}</h3>
                            </div>
                        </a>

                        <!-- Footer Putih Palet Warna & Estimasi -->
                        <div class="p-4 bg-white space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5" title="{{ $item->palette_name ?? 'Palet Warna' }}">
                                    @foreach($itemColors as $hex)
                                        <span class="w-3.5 h-3.5 rounded-full border border-brown/20 shadow-2xs" style="background-color: {{ $hex }}"></span>
                                    @endforeach
                                </div>
                                <span class="text-[11px] text-muted truncate max-w-[60%] text-right">{{ $itemCurator }}</span>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-brown/10">
                                <p class="text-xs text-muted truncate">
                                    @if($item->estimated_budget)
                                        Estimasi: <strong class="text-darkbrown">{{ $item->estimated_budget }}</strong>
                                    @else
                                        <strong class="text-darkbrown">{{ $item->palette_name ?? 'Konsep Terkurasi' }}</strong>
                                    @endif
                                </p>
                                <a href="{{ route('pelanggan.inspirasi.show', $item) }}"
                                   class="bg-[#FBECE2] hover:bg-[#F5DCCB] text-darkbrown text-[11px] font-semibold px-3 py-1.5 rounded-lg transition-colors shrink-0">
                                    Detail →
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <!-- Banner CTA Bawah: Punya Konsep Impian Sendiri? -->
        <div class="mt-14 rounded-3xl bg-gradient-to-r from-[#FDF2EA] via-[#F9E8DC] to-[#F3DCCD] p-7 sm:p-10 border border-[#ECD2C0] shadow-xs">
            <span class="inline-flex items-center gap-1.5 bg-white/90 text-darkbrown text-[11px] font-semibold px-3 py-1 rounded-full border border-brown/10 mb-4">
                <svg class="w-3.5 h-3.5 text-brown" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                </svg>
                Bespoke Concept Curation
            </span>
            <h2 class="font-serif text-2xl sm:text-3xl text-darkbrown leading-snug max-w-2xl">
                Punya Konsep Impian Sendiri?
            </h2>
            <p class="text-sm text-darkbrown/75 mt-2.5 max-w-2xl leading-relaxed">
                Hitung perkiraan biaya berdasarkan konsep dekorasi, jumlah tamu, dan vendor pilihan Anda dengan Kalkulator Anggaran Cerdas Sakura tanpa mark-up tersembunyi.
            </p>
            <div class="mt-6">
                <a href="{{ route('pelanggan.kalkulator') }}"
                   class="inline-flex items-center gap-2 bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs sm:text-sm font-semibold px-6 py-3 rounded-2xl transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>Hitung Estimasi Biaya Konsep Ini</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
