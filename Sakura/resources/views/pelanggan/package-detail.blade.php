@extends('layouts.public')

@section('title', $package->name . ' - Sakura')

@section('content')
@php
    $gallerySlides = $package->images->map(fn ($img) => [
        'src' => $img->publicUrl(),
        'thumb' => $img->thumbnailUrl(),
        'caption' => $img->caption ?? $package->name,
    ])->values();
@endphp
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    <a href="{{ route('pelanggan.katalog') }}" class="text-xs text-brown hover:underline">&larr; Kembali ke Katalog Paket</a>

    @if ($errors->any())
        <div class="mt-4 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-4 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Detail Paket (Kiri 2 kolom) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm">
                <!-- Galeri Foto Interaktif -->
                @if($gallerySlides->isNotEmpty())
                    <div class="relative h-72 sm:h-96 bg-cream group">
                        <img id="pkg-gallery-main"
                             src="{{ $gallerySlides[0]['thumb'] }}"
                             data-full-src="{{ $gallerySlides[0]['src'] }}"
                             alt="{{ $gallerySlides[0]['caption'] }}"
                             class="w-full h-full object-cover cursor-zoom-in">

                        <button type="button"
                                id="pkg-gallery-open-lightbox"
                                class="absolute bottom-3 right-3 bg-black/65 hover:bg-black/85 text-white text-xs font-medium px-3 py-1.5 rounded-full flex items-center gap-1.5 backdrop-blur-xs transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                            </svg>
                            <span id="pkg-gallery-counter">1 / {{ $gallerySlides->count() }}</span>
                        </button>

                        @if($gallerySlides->count() > 1)
                            <button type="button"
                                    id="pkg-gallery-prev"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/85 hover:bg-white text-darkbrown shadow flex items-center justify-center transition-colors"
                                    aria-label="Foto sebelumnya">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button"
                                    id="pkg-gallery-next"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/85 hover:bg-white text-darkbrown shadow flex items-center justify-center transition-colors"
                                    aria-label="Foto berikutnya">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        @endif
                    </div>

                    <p id="pkg-gallery-caption" class="px-6 pt-3 text-xs text-muted italic {{ empty($gallerySlides[0]['caption']) ? 'hidden' : '' }}">
                        {{ $gallerySlides[0]['caption'] }}
                    </p>

                    @if($gallerySlides->count() > 1)
                        <div class="p-4 flex gap-2.5 overflow-x-auto bg-cream/50 border-t border-gray-100">
                            @foreach($gallerySlides as $idx => $slide)
                                <button type="button"
                                        data-pkg-thumb="{{ $idx }}"
                                        class="pkg-thumb-btn relative h-16 w-24 shrink-0 rounded-xl overflow-hidden border-2 transition-all {{ $idx === 0 ? 'border-[#f4a6b7] ring-2 ring-[#f4a6b7]/40' : 'border-white opacity-75 hover:opacity-100' }}">
                                    <img src="{{ $slide['thumb'] }}" alt="{{ $slide['caption'] }}" loading="lazy" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="h-72 lg:h-96 bg-peach/30 flex flex-col items-center justify-center text-center px-6">
                        <svg class="w-12 h-12 text-brown/50 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="font-serif text-xl text-darkbrown">{{ $package->name }}</p>
                        <p class="text-xs text-muted mt-1">Belum ada foto galeri untuk paket ini</p>
                    </div>
                @endif
                <div class="p-6 lg:p-8">
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="bg-peach text-darkbrown text-xs font-semibold px-3 py-1 rounded-full uppercase">{{ $package->venue_type }}</span>
                        <span class="bg-cream text-muted text-xs px-3 py-1 rounded-full">{{ $package->location }}</span>
                        <span class="bg-cream text-muted text-xs px-3 py-1 rounded-full">{{ $package->guest_capacity }} Tamu</span>
                        <span class="bg-cream text-muted text-xs px-3 py-1 rounded-full">{{ $package->duration_hours }} Jam</span>
                    </div>
                    <h1 class="font-serif text-3xl text-darkbrown mb-3">{{ $package->name }}</h1>
                    <p class="text-sm text-muted leading-relaxed">{{ $package->description }}</p>
                </div>
            </div>

            <!-- Fasilitas -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                <h2 class="font-serif text-xl text-darkbrown mb-4">Fasilitas Paket</h2>
                <div class="flex flex-wrap gap-2 mb-4">
                    @if($package->has_catering)<span class="bg-green-50 text-green-700 text-xs px-3 py-1 rounded-lg border border-green-200">Katering</span>@endif
                    @if($package->has_decoration)<span class="bg-blue-50 text-blue-700 text-xs px-3 py-1 rounded-lg border border-blue-200">Dekorasi</span>@endif
                    @if($package->has_documentation)<span class="bg-purple-50 text-purple-700 text-xs px-3 py-1 rounded-lg border border-purple-200">Dokumentasi</span>@endif
                </div>
                @if($package->facilities->isNotEmpty())
                    <ul class="space-y-2 text-sm">
                        @foreach($package->facilities as $facility)
                            <li class="flex justify-between py-2 border-b border-gray-100 last:border-0">
                                <span class="font-medium text-darkbrown">{{ $facility->name }}</span>
                                <span class="text-muted">{{ $facility->detail ?? 'Termasuk' }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <!-- Rincian Biaya Acuan -->
            @if($package->costBreakdowns->isNotEmpty())
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                <h2 class="font-serif text-xl text-darkbrown mb-4">Rincian Biaya Acuan</h2>
                <div class="space-y-2 text-sm">
                    @foreach($package->costBreakdowns as $item)
                        <div class="flex justify-between items-start py-2 border-b border-gray-100 last:border-0">
                            <div>
                                <p class="font-medium text-darkbrown">{{ $item->item_name }}</p>
                                @if($item->description)<p class="text-xs text-muted">{{ $item->description }}</p>@endif
                            </div>
                            <span class="font-semibold text-darkbrown whitespace-nowrap">Rp {{ number_format($item->estimated_price, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Timeline Persiapan -->
            @if($package->timelines->isNotEmpty())
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                <h2 class="font-serif text-xl text-darkbrown mb-4">Timeline Persiapan Acara</h2>
                <div class="space-y-3">
                    @foreach($package->timelines as $tl)
                        <div class="flex gap-4 items-start bg-cream/60 rounded-xl p-3">
                            <span class="bg-brown text-white text-xs font-bold px-2.5 py-1 rounded-lg shrink-0">{{ $tl->phase_title }}</span>
                            <p class="text-sm text-darkbrown">{{ $tl->activity }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar Kanan: Harga, Vendor & Form Ajukan Konsultasi -->
        <div class="space-y-6">
            <div class="bg-cream rounded-3xl p-6 border border-peach shadow-sm">
                <p class="text-xs text-muted uppercase font-semibold">Harga Mulai Dari</p>
                <p class="font-serif text-3xl font-bold text-darkbrown mt-1 mb-5">Rp {{ number_format($package->base_price, 0, ',', '.') }}</p>

                <div class="bg-white rounded-2xl p-4 mb-5 border border-gray-100">
                    <p class="text-xs text-muted">Penyelenggara</p>
                    <a href="{{ route('pelanggan.vendors.show', $package->vendor) }}" class="font-serif text-lg text-darkbrown hover:text-brown font-semibold block">{{ $package->vendor->brand_name }}</a>
                    <p class="text-xs text-amber-600 font-semibold mt-1">★ {{ number_format($package->vendor->rating ?? 0, 1) }} ({{ $package->vendor->review_count ?? 0 }} ulasan)</p>
                </div>

                <h3 class="font-serif text-xl text-darkbrown mb-3">Ajukan Konsultasi</h3>
                @if(($unavailableDates ?? collect())->isNotEmpty())
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 mb-4 text-[11px] text-amber-800">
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
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Tanggal Pernikahan <span class="text-red-500">*</span></label>
                        <input type="date" name="event_date" value="{{ old('event_date') }}" min="{{ date('Y-m-d') }}" required class="w-full bg-white rounded-xl px-3 py-2.5 text-sm border border-gray-200">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Pesan Awal / Kebutuhan Acara <span class="text-red-500">*</span></label>
                        <textarea name="initial_message" rows="4" required placeholder="Ceritakan konsep, jumlah tamu, atau permintaan khusus Anda..." class="w-full bg-white rounded-xl px-3 py-2.5 text-sm border border-gray-200">{{ old('initial_message') }}</textarea>
                    </div>
                    <button type="submit" class="w-full bg-brown hover:bg-darkbrown text-white font-medium py-3 rounded-xl text-sm transition-colors shadow-sm">
                        Kirim Pengajuan Konsultasi →
                    </button>
                </form>
            </div>
        </div>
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
            btn.classList.toggle('border-[#f4a6b7]', isActive);
            btn.classList.toggle('ring-2', isActive);
            btn.classList.toggle('ring-[#f4a6b7]/40', isActive);
            btn.classList.toggle('border-white', !isActive);
            btn.classList.toggle('opacity-75', !isActive);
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
