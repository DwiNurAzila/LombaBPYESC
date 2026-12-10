@extends('layouts.public')

@section('title', $inspiration->title . ' - Sakura')

@section('content')
@php
    $colors = $inspiration->paletteColors();
    $curator = $inspiration->curator_name ?: ($inspiration->creator?->name ?? 'Kurator Sakura');
    $highlights = $inspiration->highlightsList();
    $ritualSteps = $inspiration->ritualStepsList();
    $equipmentItems = $inspiration->equipmentItemsList();
    $slides = $inspiration->images->map(fn ($img) => [
        'src' => Storage::url($img->image_path),
        'thumb' => Storage::url($img->image_path),
        'caption' => $inspiration->title,
    ])->values();
@endphp

<div class="bg-gradient-to-b from-[#FAF3EC] via-[#FAF6F1] to-[#FCF9F6] min-h-screen py-8 lg:py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 space-y-12">

        <!-- Back Pill -->
        <div>
            <a href="{{ route('pelanggan.inspirasi.index') }}"
               class="inline-flex items-center gap-1.5 bg-[#FBECE2] hover:bg-[#F5DCCB] text-darkbrown text-xs font-medium px-4 py-2 rounded-full transition-colors">
                <span>&larr;</span>
                <span>Kembali ke Galeri Inspirasi</span>
            </a>
        </div>

        <!-- Hero Split Card -->
        <section class="-mt-6 rounded-3xl bg-gradient-to-r from-[#FDF4EC] to-[#FBECE2] border border-[#EED5C4] overflow-hidden shadow-[0_12px_36px_-10px_rgba(74,53,37,0.1)]">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <!-- Left Image with Soft Fade -->
                <div class="lg:col-span-6 relative min-h-[300px] sm:min-h-[420px] bg-cream overflow-hidden">
                    @if($inspiration->coverUrl())
                        <img src="{{ $inspiration->coverUrl() }}"
                             alt="{{ $inspiration->title }}"
                             class="w-full h-full object-cover cursor-zoom-in"
                             onclick="if(window.SakuraLightbox){ window.SakuraLightbox.open(@json($slides), 0, @json($inspiration->title)); }">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-peach/40 font-serif text-3xl text-darkbrown px-6 text-center">
                            {{ $inspiration->title }}
                        </div>
                    @endif

                    <!-- Soft fade into right panel on desktop -->
                    <div class="hidden lg:block absolute inset-y-0 right-0 w-24 bg-gradient-to-r from-transparent to-[#FDF4EC] pointer-events-none"></div>

                    <!-- Origin / Category Badge Bottom Left -->
                    <div class="absolute bottom-5 left-5 bg-white/95 backdrop-blur-xs rounded-2xl px-4 py-2.5 shadow-sm border border-brown/10 flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-[#FDF2EA] text-brown flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-widest text-muted">{{ $inspiration->category_label ?: $inspiration->theme }}</p>
                            <p class="text-xs font-semibold text-darkbrown">{{ $inspiration->origin_label ?: $curator }}</p>
                        </div>
                    </div>
                </div>

                <!-- Right Content + 4 Highlight Cards -->
                <div class="lg:col-span-6 p-6 sm:p-8 lg:p-10 flex flex-col justify-center space-y-6">
                    <div>
                        <h1 class="font-serif text-3xl sm:text-4xl lg:text-[40px] text-darkbrown leading-tight mb-3">
                            {{ $inspiration->title }}
                        </h1>
                        <p class="text-sm text-darkbrown/80 leading-relaxed whitespace-pre-line">
                            {{ $inspiration->content }}
                        </p>
                    </div>

                    <!-- 2x2 Info Highlight Boxes -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($highlights as $idx => $hl)
                            <div class="bg-white rounded-2xl p-3.5 border border-brown/10 shadow-2xs flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-[#FDF2EA] text-brown flex items-center justify-center shrink-0">
                                    @switch($idx % 4)
                                        @case(0)
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            @break
                                        @case(1)
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707"/></svg>
                                            @break
                                        @case(2)
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                            @break
                                        @default
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    @endswitch
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-muted">{{ $hl['label'] }}</p>
                                    <p class="text-xs sm:text-sm font-bold text-darkbrown truncate">{{ $hl['value'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Palet Warna & CTA Ringkas -->
                    <div class="pt-2 border-t border-brown/10 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <span class="flex items-center gap-1.5">
                                @foreach($colors as $hex)
                                    <span class="w-4 h-4 rounded-full border border-white shadow-xs" style="background-color: {{ $hex }}" title="{{ $hex }}"></span>
                                @endforeach
                            </span>
                            <span class="text-xs font-medium text-darkbrown/80">{{ $inspiration->palette_name ?? 'Palet Terkurasi' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('pelanggan.kalkulator') }}" class="bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs font-semibold px-4 py-2 rounded-xl transition-colors">
                                Hitung Estimasi
                            </a>
                            <a href="{{ route('pelanggan.katalog', ['q' => $inspiration->theme]) }}" class="bg-white hover:bg-cream border border-brown/20 text-darkbrown text-xs font-semibold px-4 py-2 rounded-xl transition-colors">
                                Cari Paket →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Anchor Tabs: 1. Urutan Prosesi | 2. Ubarampe & Perlengkapan -->
        @if(!empty($ritualSteps) || !empty($equipmentItems))
            <div class="flex flex-wrap items-center gap-2.5">
                @if(!empty($ritualSteps))
                    <a href="#section-prosesi" class="px-5 py-2.5 rounded-full bg-[#6F533D] text-white text-xs font-semibold shadow-xs">
                        1. Urutan Prosesi Adat
                    </a>
                @endif
                @if(!empty($equipmentItems))
                    <a href="#section-perlengkapan" class="px-5 py-2.5 rounded-full bg-[#FBECE2] hover:bg-[#F5DCCB] text-darkbrown text-xs font-semibold transition-colors">
                        {{ !empty($ritualSteps) ? '2.' : '1.' }} Ubarampe &amp; Perlengkapan
                    </a>
                @endif
            </div>
        @endif

        <!-- Section 1: Urutan Prosesi -->
        @if(!empty($ritualSteps))
            <section id="section-prosesi" class="space-y-6 scroll-mt-24">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-muted mb-1">Tata Rakit Ritual Sakral</p>
                    <h2 class="font-serif text-3xl text-darkbrown">Urutan Prosesi {{ $inspiration->theme }}</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($ritualSteps as $idx => $step)
                        @php
                            $isHighlighted = !empty($step['is_highlighted']);
                            $stepNum = $idx + 1;
                            $paddedNum = str_pad((string) $stepNum, 2, '0', STR_PAD_LEFT);
                        @endphp
                        <article class="relative rounded-3xl p-6 border transition-shadow flex flex-col justify-between {{ $isHighlighted ? 'bg-[#FBECE2] border-[#E8C8B4] shadow-sm' : 'bg-white border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)]' }}">
                            <!-- Faint Numbered Watermark Corner -->
                            <span class="absolute top-4 right-5 w-10 h-10 rounded-full {{ $isHighlighted ? 'bg-white/60 text-brown/45' : 'bg-[#FAF5EF] text-brown/35' }} font-serif text-lg font-bold flex items-center justify-center">
                                {{ $paddedNum }}
                            </span>

                            <div>
                                <div class="flex items-center gap-2.5 mb-3 pr-12">
                                    <span class="w-6 h-6 rounded-full text-[11px] font-bold flex items-center justify-center shrink-0 {{ $isHighlighted ? 'bg-[#6F533D] text-white' : 'bg-[#F3DFD1] text-darkbrown' }}">
                                        {{ $stepNum }}
                                    </span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider {{ $isHighlighted ? 'text-darkbrown' : 'text-muted' }}">
                                        {{ $step['phase_label'] }}
                                    </span>
                                </div>

                                <h3 class="font-serif text-xl text-darkbrown mb-2">{{ $step['title'] }}</h3>
                                @if(!empty($step['description']))
                                    <p class="text-xs sm:text-sm text-darkbrown/75 leading-relaxed mb-5">{{ $step['description'] }}</p>
                                @endif
                            </div>

                            @if(!empty($step['meaning']))
                                <div class="rounded-2xl p-3.5 text-xs leading-relaxed flex items-start gap-2.5 {{ $isHighlighted ? 'bg-white text-darkbrown' : 'bg-[#FDF2EA] text-darkbrown/85' }}">
                                    <span class="text-brown shrink-0 mt-0.5">✦</span>
                                    <p><strong class="text-darkbrown">Makna:</strong> {{ $step['meaning'] }}</p>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Section 2: Ubarampe & Perlengkapan Lengkap -->
        @if(!empty($equipmentItems))
            <section id="section-perlengkapan" class="space-y-6 scroll-mt-24">
                <div>
                    <h2 class="font-serif text-3xl text-darkbrown">Ubarampe &amp; Perlengkapan Lengkap</h2>
                    <p class="text-sm text-muted mt-1 max-w-2xl">
                        Komponen perlengkapan yang disiapkan secara higienis, segar, dan berstandar tata laksana oleh {{ $curator }}.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($equipmentItems as $eq)
                        <article class="bg-white rounded-3xl p-6 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] flex flex-col justify-between">
                            <div>
                                <div class="w-10 h-10 rounded-xl bg-[#FDF2EA] text-brown flex items-center justify-center mb-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                <h3 class="font-serif text-lg text-darkbrown mb-2">{{ $eq['title'] }}</h3>
                                @if(!empty($eq['description']))
                                    <p class="text-xs text-muted leading-relaxed mb-5">{{ $eq['description'] }}</p>
                                @endif
                            </div>

                            <div class="pt-3 border-t border-brown/10 flex items-center justify-between gap-2 text-[10px] font-bold uppercase tracking-wider text-muted">
                                <span>STATUS: {{ $eq['status_label'] ?? 'TERSEDIA PAKET' }}</span>
                                <span class="w-5 h-5 rounded-full border border-brown/30 text-brown flex items-center justify-center">✓</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Section 3: Dokumentasi Sakral & Referensi Visual -->
        @if($inspiration->images->isNotEmpty())
            <section class="space-y-6">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-muted mb-1">Keintiman Suasana</p>
                        <h2 class="font-serif text-3xl text-darkbrown">Dokumentasi Sakral yang Menggetarkan Hati</h2>
                    </div>
                    <p class="text-xs sm:text-sm text-muted max-w-sm">
                        Abadikan setiap momen doa restu dan kehangatan keluarga dalam kenangan visual bernilai pusaka.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($inspiration->images as $idx => $img)
                        <button type="button"
                                onclick="if(window.SakuraLightbox){ window.SakuraLightbox.open(@json($slides), {{ $idx }}, @json($inspiration->title)); }"
                                class="relative h-64 rounded-2xl overflow-hidden border border-brown/10 shadow-sm group text-left">
                            <img src="{{ Storage::url($img->image_path) }}"
                                 alt="{{ $inspiration->title }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                            <p class="absolute bottom-3.5 left-4 right-4 text-xs font-medium text-white truncate">
                                {{ $inspiration->title }} ({{ $idx + 1 }}/{{ $inspiration->images->count() }})
                            </p>
                        </button>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>

@include('components.lightbox')
@endsection
