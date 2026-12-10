@extends('layouts.public')

@section('title', $package->name . ' - Sakura')

@section('content')
@php
    $gallerySlides = $package->images->map(fn ($img) => [
        'src' => $img->publicUrl(),
        'thumb' => $img->thumbnailUrl(),
        'caption' => $img->caption ?? $package->name,
    ])->values();

    $capacityRange = ($package->capacity_min && $package->capacity_max && $package->capacity_min < $package->capacity_max)
        ? "{$package->capacity_min}–{$package->capacity_max} Tamu"
        : "{$package->guest_capacity} Tamu";

    $totalEstimatedCost = $package->costBreakdowns->sum('estimated_price');
    $excludedItems = $package->excludedItemsList();
    $reviews = $package->vendor->reviews ?? collect();
@endphp

<div class="bg-gradient-to-b from-[#FAF3EC] via-[#FAF6F1] to-[#FCF9F6] min-h-screen py-8 lg:py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 space-y-14">

        <!-- Breadcrumb -->
        <div>
            <nav class="text-xs text-muted flex flex-wrap items-center gap-1.5" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-brown transition-colors">Beranda</a>
                <span>/</span>
                <a href="{{ route('pelanggan.katalog') }}" class="hover:text-brown transition-colors">Katalog Paket</a>
                <span>/</span>
                <a href="{{ route('pelanggan.vendors.show', $package->vendor) }}" class="hover:text-brown transition-colors">{{ $package->vendor->brand_name }}</a>
                <span>/</span>
                <span class="text-darkbrown font-medium">{{ $package->name }}</span>
            </nav>

            @if ($errors->any())
                <div class="mt-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 rounded-r-xl text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Hero Section: Galeri Kiri + Kartu Ringkas & Konsultasi Kanan -->
        <section class="-mt-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Kiri: Galeri Foto + Thumbnail Strip -->
            <div class="lg:col-span-7 space-y-3.5">
                @if($gallerySlides->isNotEmpty())
                    <div class="relative h-72 sm:h-[430px] rounded-3xl overflow-hidden bg-cream border border-brown/10 shadow-[0_10px_30px_-10px_rgba(74,53,37,0.1)] group">
                        <img id="pkg-gallery-main"
                             src="{{ $gallerySlides[0]['thumb'] }}"
                             data-full-src="{{ $gallerySlides[0]['src'] }}"
                             alt="{{ $gallerySlides[0]['caption'] }}"
                             class="w-full h-full object-cover cursor-zoom-in">

                        <span class="absolute top-4 left-4 inline-flex items-center gap-1.5 bg-white/95 text-darkbrown text-xs font-semibold px-3.5 py-1.5 rounded-full shadow-xs">
                            <svg class="w-3.5 h-3.5 text-brown" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Terverifikasi &amp; 0% Mark-up
                        </span>

                        <button type="button"
                                id="pkg-gallery-open-lightbox"
                                class="absolute bottom-4 right-4 bg-black/65 hover:bg-black/85 text-white text-xs font-medium px-3.5 py-1.5 rounded-full flex items-center gap-1.5 backdrop-blur-xs transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                            </svg>
                            <span id="pkg-gallery-counter">1 / {{ $gallerySlides->count() }}</span>
                        </button>

                        @if($gallerySlides->count() > 1)
                            <button type="button"
                                    id="pkg-gallery-prev"
                                    class="absolute left-3.5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/85 hover:bg-white text-darkbrown shadow flex items-center justify-center transition-colors"
                                    aria-label="Foto sebelumnya">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button"
                                    id="pkg-gallery-next"
                                    class="absolute right-3.5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/85 hover:bg-white text-darkbrown shadow flex items-center justify-center transition-colors"
                                    aria-label="Foto berikutnya">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        @endif
                    </div>

                    <p id="pkg-gallery-caption" class="text-xs text-muted italic px-1 {{ empty($gallerySlides[0]['caption']) ? 'hidden' : '' }}">
                        {{ $gallerySlides[0]['caption'] }}
                    </p>

                    @if($gallerySlides->count() > 1)
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                            @foreach($gallerySlides as $idx => $slide)
                                <button type="button"
                                        data-pkg-thumb="{{ $idx }}"
                                        class="pkg-thumb-btn relative h-24 rounded-2xl overflow-hidden border-2 transition-all {{ $idx === 0 ? 'border-brown ring-2 ring-brown/25' : 'border-white opacity-80 hover:opacity-100' }}">
                                    <img src="{{ $slide['thumb'] }}" alt="{{ $slide['caption'] }}" loading="lazy" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="h-72 sm:h-[430px] rounded-3xl bg-peach/30 border border-brown/10 flex flex-col items-center justify-center text-center px-6">
                        <svg class="w-12 h-12 text-brown/50 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="font-serif text-xl text-darkbrown">{{ $package->name }}</p>
                        <p class="text-xs text-muted mt-1">Belum ada foto galeri untuk paket ini</p>
                    </div>
                @endif
            </div>

            <!-- Kanan: Kartu Ringkas Paket & Form Konsultasi -->
            <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-7 border border-brown/15 shadow-[0_12px_36px_-10px_rgba(74,53,37,0.1)] lg:sticky lg:top-24 space-y-5">
                <div class="space-y-2 pb-4 border-b border-brown/10">
                    <a href="{{ route('pelanggan.vendors.show', $package->vendor) }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-darkbrown hover:text-brown transition-colors">
                        <svg class="w-3.5 h-3.5 text-brown shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                        </svg>
                        <span>{{ $package->vendor->brand_name }}, {{ $package->location }}</span>
                    </a>
                    <div>
                        <span class="inline-flex items-center gap-1 bg-[#FAF5EF] border border-brown/10 text-darkbrown text-xs font-semibold px-3 py-1 rounded-full">
                            <span class="text-amber-500">★</span> {{ number_format($package->vendor->rating ?? 0, 2) }}
                            <span class="text-muted font-normal">({{ $package->vendor->review_count ?? 0 }} ulasan)</span>
                        </span>
                    </div>
                </div>

                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-muted mb-1">
                        Paket Terkurasi • {{ ucfirst($package->venue_type) }} • {{ $package->duration_hours }} Jam
                    </p>
                    <h1 class="font-serif text-3xl text-darkbrown leading-snug">
                        {{ $package->name }} ({{ $capacityRange }})
                    </h1>
                    <p class="text-xs text-muted mt-2 leading-relaxed">{{ $package->description }}</p>
                </div>

                <!-- Kotak Harga Transparan -->
                <div class="bg-[#FDF2EA] rounded-2xl p-4 border border-[#F3DFD1] space-y-1.5">
                    <div class="flex items-center justify-between text-[11px] text-muted">
                        <span>Harga Transparan All-In</span>
                        <span class="font-medium text-brown">Tanpa Biaya Tersembunyi</span>
                    </div>
                    <p class="font-serif text-3xl font-bold text-darkbrown">
                        Rp {{ number_format($package->base_price, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-darkbrown/75 leading-snug">
                        Sudah termasuk rincian biaya terbuka &amp; perlindungan pembayaran bertahap Sakura.
                    </p>
                </div>

                <!-- Tombol Aksi Utama -->
                <div class="space-y-2.5">
                    <button type="button"
                            onclick="document.getElementById('konsultasi-modal').classList.remove('hidden')"
                            class="w-full bg-[#7D5E46] hover:bg-[#4A3525] text-white text-xs sm:text-sm font-semibold py-3.5 px-4 rounded-xl transition-colors shadow-xs flex items-center justify-center gap-2">
                        <span>Ajukan Jadwal Konsultasi</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </button>

                    <a href="{{ route('pelanggan.pembanding', ['package_a' => $package->id]) }}"
                       class="w-full bg-white hover:bg-[#FAF5EF] border border-brown/20 text-darkbrown text-xs font-semibold py-3 px-4 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <span>Bandingkan Paket</span>
                    </a>
                </div>

                <div class="flex items-center justify-between text-[11px] text-muted pt-1">
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-brown" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Pembayaran Bertahap Aman
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-brown" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Respon Maks. 48 Jam
                    </span>
                </div>
            </div>
        </section>

        <!-- Section 1: Rincian Transparansi Biaya -->
        @if($package->costBreakdowns->isNotEmpty())
            <section class="pt-6 border-t border-brown/10 space-y-6">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-muted mb-1">Transparansi Penuh</p>
                    <h2 class="font-serif text-3xl text-darkbrown">Rincian Transparansi Biaya</h2>
                    <p class="text-sm text-muted mt-1 max-w-xl">
                        Setiap alokasi biaya acuan ditampilkan secara terbuka tanpa komisi tersembunyi sehingga Anda mengetahui nilai pasti tiap komponen acara.
                    </p>
                </div>

                <div class="bg-white rounded-3xl overflow-hidden border border-brown/10 shadow-[0_8px_30px_-8px_rgba(74,53,37,0.08)]">
                    <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-brown/10">
                        @php
                            $chunks = $package->costBreakdowns->split(2);
                        @endphp
                        @foreach($chunks as $colItems)
                            <div class="divide-y divide-brown/10">
                                @foreach($colItems as $item)
                                    <div class="p-6 flex items-start justify-between gap-4">
                                        <div class="space-y-1">
                                            <h3 class="text-sm sm:text-base font-semibold text-darkbrown">{{ $item->item_name }}</h3>
                                            @if($item->description)
                                                <p class="text-xs text-muted leading-relaxed">{{ $item->description }}</p>
                                            @endif
                                        </div>
                                        <span class="font-serif text-base sm:text-lg font-bold text-darkbrown whitespace-nowrap">
                                            Rp {{ number_format($item->estimated_price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    <div class="bg-[#FDF2EA] px-6 py-4 border-t border-[#F3DFD1] flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2 text-sm font-semibold text-darkbrown">
                            <svg class="w-4 h-4 text-brown" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Total Investasi Paket</span>
                        </div>
                        <div class="flex items-baseline gap-3">
                            <span class="text-[11px] text-muted">Estimasi acuan transparan</span>
                            <span class="font-serif text-xl sm:text-2xl font-bold text-darkbrown">
                                Rp {{ number_format($totalEstimatedCost > 0 ? $totalEstimatedCost : $package->base_price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- Section 2: Fasilitas Termasuk (Include) vs Belum Termasuk (Exclude) -->
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Include Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)]">
                <div class="flex items-center gap-2.5 mb-5">
                    <span class="w-7 h-7 rounded-full bg-[#FDF2EA] text-brown flex items-center justify-center text-xs font-bold">✓</span>
                    <h2 class="font-serif text-xl sm:text-2xl text-darkbrown">Fasilitas Termasuk (Include)</h2>
                </div>

                <ul class="space-y-3 text-xs sm:text-sm text-darkbrown/85">
                    @if($package->has_catering)
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#6F533D] text-white flex items-center justify-center text-[10px] shrink-0 mt-0.5">✓</span>
                            <span><strong>Layanan Katering Utama</strong> termasuk penyajian menu pilihan untuk tamu undangan.</span>
                        </li>
                    @endif
                    @if($package->has_decoration)
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#6F533D] text-white flex items-center justify-center text-[10px] shrink-0 mt-0.5">✓</span>
                            <span><strong>Dekorasi Pelaminan &amp; Floral</strong> lengkap sesuai konsep {{ ucfirst($package->venue_type) }}.</span>
                        </li>
                    @endif
                    @if($package->has_documentation)
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#6F533D] text-white flex items-center justify-center text-[10px] shrink-0 mt-0.5">✓</span>
                            <span><strong>Dokumentasi Foto &amp; Video</strong> selama {{ $package->duration_hours }} jam rangkaian acara.</span>
                        </li>
                    @endif
                    @foreach($package->facilities as $facility)
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#6F533D] text-white flex items-center justify-center text-[10px] shrink-0 mt-0.5">✓</span>
                            <span><strong>{{ $facility->name }}</strong>{{ $facility->detail ? ' — ' . $facility->detail : '' }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Exclude Card -->
            <div class="bg-[#FDF4EC] rounded-3xl p-6 sm:p-7 border border-[#EED5C4]">
                <div class="flex items-center gap-2.5 mb-5">
                    <span class="w-7 h-7 rounded-full bg-white text-brown flex items-center justify-center text-xs font-bold border border-brown/15">&times;</span>
                    <h2 class="font-serif text-xl sm:text-2xl text-darkbrown">Belum Termasuk (Exclude)</h2>
                </div>

                <ul class="space-y-3 text-xs sm:text-sm text-darkbrown/80">
                    @foreach($excludedItems as $exItem)
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-white text-muted border border-brown/20 flex items-center justify-center text-[11px] shrink-0 mt-0.5">&times;</span>
                            <span>{{ $exItem }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <!-- Section 3: Timeline Persiapan & Dukungan Acara -->
        @if($package->timelines->isNotEmpty())
            <section class="pt-6 border-t border-brown/10 space-y-6">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-muted mb-1">Alur Kerja Terstruktur</p>
                    <h2 class="font-serif text-3xl text-darkbrown">Timeline Persiapan &amp; Dukungan Acara</h2>
                    <p class="text-sm text-muted mt-1">Pendampingan tenang dan terukur sejak persiapan awal hingga momen sakral selesai.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($package->timelines as $tl)
                        @php $isHariH = str_contains(strtolower($tl->phase_title), 'hari-h'); @endphp
                        <article class="bg-white rounded-2xl p-5 border border-brown/10 shadow-[0_6px_20px_-6px_rgba(74,53,37,0.06)] space-y-3">
                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold {{ $isHariH ? 'bg-[#6F533D] text-white' : 'bg-[#FBECE2] text-darkbrown' }}">
                                {{ $tl->phase_title }}
                            </span>
                            <p class="text-sm font-medium text-darkbrown leading-relaxed">{{ $tl->activity }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Section 4: Ulasan Pasangan Terverifikasi -->
        <section class="pt-6 border-t border-brown/10 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-muted mb-1">Cerita Nyata</p>
                    <h2 class="font-serif text-3xl text-darkbrown">Ulasan Pasangan Terverifikasi</h2>
                </div>
                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-muted">
                    <svg class="w-4 h-4 text-brown" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    100% dari pasangan yang bertransaksi via Sakura
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($reviews as $review)
                    <article class="bg-white rounded-3xl p-6 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <div class="text-brown text-sm tracking-wide">
                                    @for($s = 1; $s <= 5; $s++)
                                        <span>{{ $s <= $review->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                                <span class="text-[11px] text-muted">{{ $review->created_at?->format('d M Y') }}</span>
                            </div>
                            <p class="text-sm text-darkbrown leading-relaxed">“{{ $review->comment }}”</p>
                            @if($review->vendor_reply)
                                <p class="mt-3 text-xs text-muted bg-[#FAF5EF] rounded-xl p-3">
                                    <strong class="text-darkbrown">Balasan Vendor:</strong> {{ $review->vendor_reply }}
                                </p>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-brown/10 flex items-center justify-between text-xs">
                            <strong class="text-darkbrown">{{ $review->user->couple_name ?? $review->user->name }}</strong>
                            <span class="text-muted">{{ $package->location }} • {{ $package->guest_capacity }} Tamu</span>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-8 text-center border border-dashed border-brown/20">
                        <p class="text-sm text-muted">Belum ada ulasan untuk paket ini.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</div>

<!-- Modal Ajukan Konsultasi -->
<div id="konsultasi-modal" class="fixed inset-0 z-50 {{ $errors->any() ? '' : 'hidden' }} bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-brown/15 space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-brown">Konsultasi Gratis</p>
                <h2 class="font-serif text-2xl text-darkbrown">Ajukan Jadwal Konsultasi</h2>
            </div>
            <button type="button" onclick="document.getElementById('konsultasi-modal').classList.add('hidden')" class="text-muted hover:text-darkbrown text-2xl leading-none">&times;</button>
        </div>

        @if(($unavailableDates ?? collect())->isNotEmpty())
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-[11px] text-amber-800">
                <strong class="block mb-1">Tanggal Tidak Tersedia / Terisi:</strong>
                @foreach($unavailableDates as $av)
                    <span class="inline-block bg-white border border-amber-200 px-2 py-0.5 rounded mr-1 mb-1">
                        {{ $av->date->format('d M Y') }} ({{ $av->status }})
                    </span>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('pelanggan.konsultasi.store', $package) }}" class="space-y-4">
            @csrf
            <div>
                <label class="text-xs font-semibold text-darkbrown block mb-1">Tanggal Pernikahan <span class="text-rose-500">*</span></label>
                <input type="date" name="event_date" value="{{ old('event_date') }}" min="{{ date('Y-m-d') }}" required class="w-full bg-[#FAF6F1] rounded-xl px-3.5 py-2.5 text-sm border border-brown/15 focus:border-brown outline-none">
            </div>
            <div>
                <label class="text-xs font-semibold text-darkbrown block mb-1">Pesan Awal / Kebutuhan Acara <span class="text-rose-500">*</span></label>
                <textarea name="initial_message" rows="4" required placeholder="Ceritakan konsep, jumlah tamu, atau permintaan khusus Anda..." class="w-full bg-[#FAF6F1] rounded-xl px-3.5 py-2.5 text-sm border border-brown/15 focus:border-brown outline-none">{{ old('initial_message') }}</textarea>
            </div>
            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button type="button" onclick="document.getElementById('konsultasi-modal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl border border-brown/20 text-xs font-semibold text-darkbrown">Batal</button>
                <button type="submit" class="bg-[#7D5E46] hover:bg-[#4A3525] text-white font-semibold px-6 py-2.5 rounded-xl text-xs sm:text-sm transition-colors shadow-xs">
                    Kirim Pengajuan Konsultasi →
                </button>
            </div>
        </form>
    </div>
</div>

@include('components.lightbox')

@if($gallerySlides->isNotEmpty())
<script>
document.addEventListener('DOMContentLoaded', function () {
    var slides = @json($gallerySlides);
    var packageTitle = @json($package->name);
    var currentIndex = 0;

    var mainImg = document.getElementById('pkg-gallery-main');
    var counter = document.getElementById('pkg-gallery-counter');
    var caption = document.getElementById('pkg-gallery-caption');
    var prevBtn = document.getElementById('pkg-gallery-prev');
    var nextBtn = document.getElementById('pkg-gallery-next');
    var openBtn = document.getElementById('pkg-gallery-open-lightbox');
    var thumbBtns = document.querySelectorAll('[data-pkg-thumb]');

    function showSlide(idx) {
        if (!slides.length || !mainImg) return;
        currentIndex = (idx + slides.length) % slides.length;
        var slide = slides[currentIndex];
        mainImg.src = slide.thumb;
        mainImg.alt = slide.caption || packageTitle;
        if (counter) counter.textContent = (currentIndex + 1) + ' / ' + slides.length;
        if (caption) {
            caption.textContent = slide.caption || '';
            caption.classList.toggle('hidden', !slide.caption);
        }
        thumbBtns.forEach(function (btn) {
            var isActive = Number(btn.getAttribute('data-pkg-thumb')) === currentIndex;
            btn.classList.toggle('border-brown', isActive);
            btn.classList.toggle('ring-2', isActive);
            btn.classList.toggle('ring-brown/25', isActive);
            btn.classList.toggle('border-white', !isActive);
            btn.classList.toggle('opacity-80', !isActive);
        });
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { showSlide(currentIndex - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { showSlide(currentIndex + 1); });

    thumbBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            showSlide(Number(btn.getAttribute('data-pkg-thumb')));
        });
    });

    function openLightboxAtCurrent() {
        if (window.SakuraLightbox) {
            window.SakuraLightbox.open(slides, currentIndex, packageTitle);
        }
    }

    if (mainImg) mainImg.addEventListener('click', openLightboxAtCurrent);
    if (openBtn) openBtn.addEventListener('click', openLightboxAtCurrent);
});
</script>
@endif
@endsection
