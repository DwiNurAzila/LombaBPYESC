@extends('layouts.public')

@section('title', $package->name . ' - Sakura')

@section('content')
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
                <div class="h-72 lg:h-96 bg-cream">
                    @if($package->coverUrl())
                        <img src="{{ $package->coverUrl() }}" alt="{{ $package->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-peach/40 font-serif text-3xl text-darkbrown px-6 text-center">{{ $package->name }}</div>
                    @endif
                </div>
                @if($package->images->count() > 1)
                    <div class="p-4 grid grid-cols-4 gap-3 bg-cream/50 border-t border-gray-100">
                        @foreach($package->images as $img)
                            <img src="{{ Storage::url($img->image_path) }}" alt="Galeri" class="h-20 w-full object-cover rounded-xl border border-white">
                        @endforeach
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
@endsection
