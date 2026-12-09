@extends('layouts.public')

@section('title', $vendor->brand_name . ' - Sakura')

@section('content')
<div class="max-w-6xl mx-auto px-4 lg:px-8 py-10">
    <a href="{{ route('pelanggan.vendors') }}" class="text-xs text-brown hover:underline">&larr; Semua Vendor</a>

    <!-- Banner & Profil Vendor -->
    <div class="mt-4 bg-white rounded-3xl overflow-hidden border border-peach shadow-sm mb-8">
        <div class="h-44 sm:h-60 bg-gradient-to-r from-peach/70 via-cream to-peach/50 relative overflow-hidden">
            @if($vendor->coverBannerUrl())
                <img src="{{ $vendor->coverBannerUrl() }}" alt="Banner {{ $vendor->brand_name }}" class="w-full h-full object-cover">
            @endif
        </div>

        <div class="p-6 lg:p-8 bg-cream/60">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 -mt-14 md:-mt-16 mb-4">
                <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                    @if($vendor->logoUrl())
                        <img src="{{ $vendor->logoUrl() }}" alt="Logo {{ $vendor->brand_name }}" class="w-24 h-24 rounded-2xl object-cover border-4 border-white shadow-md bg-white shrink-0">
                    @else
                        <div class="w-24 h-24 rounded-2xl border-4 border-white shadow-md bg-brown text-white font-serif text-3xl font-bold flex items-center justify-center shrink-0">
                            {{ strtoupper(mb_substr($vendor->brand_name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="pt-2 sm:pb-1">
                        <span class="inline-block bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full mb-1">Vendor Terverifikasi</span>
                        <h1 class="font-serif text-2xl sm:text-3xl text-darkbrown">{{ $vendor->brand_name }}</h1>
                        <p class="text-sm text-muted mt-0.5">{{ $vendor->address ?? '-' }} {{ $vendor->social_media ? '• ' . $vendor->social_media : '' }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl px-5 py-3 border border-gray-100 text-center self-start md:self-auto shrink-0 shadow-xs">
                    <p class="text-xl font-bold text-amber-600">★ {{ number_format($vendor->rating ?? 0, 1) }}</p>
                    <p class="text-xs text-muted">{{ $vendor->review_count ?? 0 }} ulasan</p>
                </div>
            </div>

            @if($vendor->description)
                <p class="text-sm text-darkbrown leading-relaxed">{{ $vendor->description }}</p>
            @endif
        </div>
    </div>

    <!-- Navigasi Tab: Portofolio | Paket | Review -->
    <div class="flex items-center gap-2 border-b border-brown/15 mb-6" role="tablist">
        <button type="button"
                data-vendor-tab="portofolio"
                class="vendor-tab-btn px-5 py-2.5 text-sm font-semibold rounded-t-xl border-b-2 border-[#f4a6b7] bg-white text-darkbrown transition-colors">
            Portofolio ({{ $vendor->portfolios->count() }})
        </button>
        <button type="button"
                data-vendor-tab="paket"
                class="vendor-tab-btn px-5 py-2.5 text-sm font-medium rounded-t-xl border-b-2 border-transparent text-muted hover:text-darkbrown hover:bg-white/60 transition-colors">
            Paket ({{ $vendor->packages->count() }})
        </button>
        <button type="button"
                data-vendor-tab="review"
                class="vendor-tab-btn px-5 py-2.5 text-sm font-medium rounded-t-xl border-b-2 border-transparent text-muted hover:text-darkbrown hover:bg-white/60 transition-colors">
            Review ({{ $vendor->reviews->count() }})
        </button>
    </div>

    <!-- Tab 1: Portofolio -->
    <section id="vendor-panel-portofolio" class="vendor-tab-panel">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($vendor->portfolios as $portfolio)
                @php
                    $albumPhotos = $portfolio->images->map(fn ($img) => [
                        'src' => $img->publicUrl(),
                        'caption' => $img->caption ?? $portfolio->title,
                    ])->values();
                @endphp
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow flex flex-col">
                    <button type="button"
                            data-open-album
                            data-album-title="{{ $portfolio->title }}"
                            data-album-photos='@json($albumPhotos)'
                            class="text-left relative h-52 bg-cream overflow-hidden group w-full">
                        @if($portfolio->coverThumbnailUrl())
                            <img src="{{ $portfolio->coverThumbnailUrl() }}"
                                 alt="{{ $portfolio->title }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-peach/30 text-muted text-xs px-4">
                                <svg class="w-8 h-8 text-brown/50 mb-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Belum ada foto</span>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 bg-white/90 text-darkbrown text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full">
                            {{ $portfolio->venue_type }}
                        </span>
                        <span class="absolute bottom-2.5 right-2.5 bg-darkbrown/85 text-white text-[10px] font-semibold px-2.5 py-0.5 rounded-full">
                            {{ $portfolio->images->count() }} Foto • Klik Buka Galeri
                        </span>
                    </button>

                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-serif text-lg text-darkbrown leading-snug">{{ $portfolio->title }}</h3>
                        <p class="text-xs text-muted mt-1">
                            {{ $portfolio->city ?? '-' }} {{ $portfolio->event_date ? '• ' . $portfolio->event_date->format('d M Y') : '' }}
                        </p>
                        @if($portfolio->description)
                            <p class="text-xs text-darkbrown/80 mt-2.5 line-clamp-2 flex-1">{{ $portfolio->description }}</p>
                        @endif
                        @if($portfolio->package)
                            <div class="mt-3 pt-3 border-t border-gray-100">
                                <a href="{{ route('pelanggan.paket.show', $portfolio->package) }}" class="text-xs font-semibold text-brown hover:underline">
                                    Paket terkait: {{ $portfolio->package->name }} →
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-cream/70 rounded-3xl p-12 text-center border border-dashed border-brown/25">
                    <svg class="w-12 h-12 text-brown/45 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="font-serif text-lg text-darkbrown">Belum ada portofolio</p>
                    <p class="text-xs text-muted mt-1">Vendor belum mengunggah album portofolio acara.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Tab 2: Paket -->
    <section id="vendor-panel-paket" class="vendor-tab-panel hidden">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($vendor->packages as $package)
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm flex flex-col justify-between">
                    <div class="relative h-44 bg-cream overflow-hidden">
                        @if($package->coverThumbnailUrl())
                            <img src="{{ $package->coverThumbnailUrl() }}" alt="{{ $package->name }}" loading="lazy" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-peach/30 font-serif text-base text-darkbrown px-4 text-center">{{ $package->name }}</div>
                        @endif
                        <span class="absolute top-2.5 left-2.5 bg-white/90 text-darkbrown text-[10px] font-bold uppercase px-2 py-0.5 rounded-full">{{ $package->venue_type }}</span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif text-lg text-darkbrown mb-1">{{ $package->name }}</h3>
                            <p class="text-xs text-muted mb-3">{{ $package->location }} • {{ $package->guest_capacity }} Tamu</p>
                            <p class="text-sm font-bold text-darkbrown mb-4">Rp {{ number_format($package->base_price, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('pelanggan.paket.show', $package) }}" class="bg-brown hover:bg-darkbrown text-white text-xs font-medium py-2.5 rounded-xl text-center transition-colors">Lihat Detail &amp; Galeri</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-cream/70 rounded-2xl p-8 text-center border border-dashed border-brown/20">
                    <p class="text-sm text-muted">Belum ada paket aktif.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Tab 3: Review -->
    <section id="vendor-panel-review" class="vendor-tab-panel hidden">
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
                <div class="bg-cream/70 rounded-2xl p-8 text-center border border-dashed border-brown/20">
                    <p class="text-sm text-muted">Belum ada ulasan.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>

@include('components.lightbox')

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tabButtons = document.querySelectorAll('.vendor-tab-btn');
    var tabPanels = document.querySelectorAll('.vendor-tab-panel');

    tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = btn.getAttribute('data-vendor-tab');

            tabButtons.forEach(function (b) {
                var active = b === btn;
                b.classList.toggle('border-[#f4a6b7]', active);
                b.classList.toggle('bg-white', active);
                b.classList.toggle('text-darkbrown', active);
                b.classList.toggle('font-semibold', active);
                b.classList.toggle('border-transparent', !active);
                b.classList.toggle('text-muted', !active);
            });

            tabPanels.forEach(function (panel) {
                panel.classList.toggle('hidden', panel.id !== 'vendor-panel-' + target);
            });
        });
    });

    document.querySelectorAll('[data-open-album]').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            try {
                var photos = JSON.parse(trigger.getAttribute('data-album-photos') || '[]');
                var title = trigger.getAttribute('data-album-title') || 'Portofolio';
                if (photos.length && window.SakuraLightbox) {
                    window.SakuraLightbox.open(photos, 0, title);
                }
            } catch (e) {}
        });
    });
});
</script>
@endsection
