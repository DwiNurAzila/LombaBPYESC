@extends('layouts.public')

@section('title', 'Sakura - Wujudkan Hari yang Paling Berarti')

@section('content')
    <!-- ================= HERO SECTION ================= -->
    <section class="relative w-full h-[500px] lg:h-[600px] flex items-center justify-center">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?q=80&w=2000&auto=format&fit=crop" alt="Wedding Background" class="w-full h-full object-cover brightness-[0.6]">
        </div>

        <!-- Content -->
        <div class="relative z-10 w-full max-w-5xl mx-auto px-4 text-center mt-[-40px]">
            <p class="text-xs lg:text-sm font-semibold tracking-[0.2em] text-peach uppercase mb-4">Rencanakan dengan Tenang</p>
            <h1 class="font-serif text-4xl lg:text-6xl text-white leading-tight mb-6 drop-shadow-lg">
                Wujudkan hari yang<br><span class="italic font-light">paling berarti.</span>
            </h1>
            <p class="text-sm lg:text-base text-white/90 max-w-xl mx-auto mb-10 leading-relaxed">
                Temukan vendor terpercaya, bandingkan paket, dan atur anggaran pernikahanmu dalam satu tempat.
            </p>

            <!-- Search Bar -->
            <div class="bg-white rounded-2xl p-2 flex flex-col md:flex-row items-center gap-2 shadow-xl max-w-3xl mx-auto">
                <div class="flex-1 w-full px-4 py-2 border-b md:border-b-0 md:border-r border-gray-100">
                    <label class="text-[9px] font-bold text-muted uppercase tracking-wider block mb-1">Lokasi</label>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <input type="text" placeholder="Yogyakarta" class="w-full text-sm font-medium text-darkbrown outline-none placeholder:text-darkbrown/50">
                    </div>
                </div>
                <div class="flex-1 w-full px-4 py-2 border-b md:border-b-0 md:border-r border-gray-100">
                    <label class="text-[9px] font-bold text-muted uppercase tracking-wider block mb-1">Budget Maksimal</label>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <input type="text" placeholder="Rp 150 juta" class="w-full text-sm font-medium text-darkbrown outline-none placeholder:text-darkbrown/50">
                    </div>
                </div>
                <div class="flex-1 w-full px-4 py-2">
                    <label class="text-[9px] font-bold text-muted uppercase tracking-wider block mb-1">Konsep</label>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        <input type="text" placeholder="Modern elegan" class="w-full text-sm font-medium text-darkbrown outline-none placeholder:text-darkbrown/50">
                    </div>
                </div>
                <a href="{{ route('pelanggan.katalog') }}" class="w-full md:w-auto bg-darkbrown hover:bg-brown text-white px-6 py-3.5 rounded-xl transition-colors flex items-center justify-center gap-2 text-sm font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Cari vendor
                </a>
            </div>
        </div>
    </section>

    <!-- ================= SIMULATOR SECTION ================= -->
    <section class="py-16 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="bg-[#FAF6F1] rounded-[2rem] p-8 lg:p-12 flex flex-col lg:flex-row gap-12 items-center shadow-sm border border-peach">
                
                <!-- Kiri: Input -->
                <div class="w-full lg:w-5/12">
                    <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-2">Simulator Real-Time</p>
                    <h2 class="font-serif text-3xl lg:text-4xl text-darkbrown mb-4 leading-tight">Simulasi Distribusi Budget Berimbang</h2>
                    <p class="text-sm text-muted mb-8 leading-relaxed">Geser nilai plafon yang Anda rencanakan untuk melihat komposisi ideal sesuai rasio rekomendasi riset.</p>
                    
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-4">
                        <label class="text-[10px] font-bold text-darkbrown uppercase tracking-wider block mb-2">Masukan Dana Pernikahan Anda</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-muted font-medium">Rp.</span>
                            <input type="text" value="1.200.000.000" class="w-full bg-[#FAF6F1] rounded-xl pl-12 pr-4 py-3 text-lg font-semibold text-darkbrown outline-none border border-transparent focus:border-brown/30">
                        </div>
                    </div>

                    <div class="flex items-center justify-between bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-8">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span class="text-xs text-muted">Estimasi Tamu Ideal:</span>
                        </div>
                        <span class="text-sm font-bold text-darkbrown">350 - 450 Undangan</span>
                    </div>

                    <a href="{{ route('pelanggan.kalkulator') }}" class="w-full bg-[#8B6A4F] hover:bg-darkbrown text-white font-medium py-4 rounded-xl transition-all shadow-md text-sm flex items-center justify-center">
                        Buka Kalkulator Lengkap 28 Komponen →
                    </a>
                </div>

                <!-- Kanan: Hasil Simulasi -->
                <div class="w-full lg:w-7/12 bg-white rounded-2xl p-6 lg:p-8 shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6 border-b border-gray-100 pb-4">
                        <span class="text-[10px] font-bold text-muted uppercase tracking-wider">Alokasi Standar Dana (5 Pilar Kunci)</span>
                        <span class="text-[10px] font-bold text-green-600 bg-green-50 px-2 py-1 rounded">100% Terdistribusi</span>
                    </div>

                    <div class="space-y-5">
                        <!-- Item 1 -->
                        <div>
                            <div class="flex justify-between text-sm mb-1.5">
                                <span class="font-medium text-darkbrown">Gedung & Katering Jamuan</span>
                                <span class="font-bold text-darkbrown">42% <span class="text-muted font-normal ml-1">Rp 50.400.000</span></span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2"><div class="bg-[#8B6A4F] h-2 rounded-full" style="width: 42%"></div></div>
                        </div>
                        <!-- Item 2 -->
                        <div>
                            <div class="flex justify-between text-sm mb-1.5">
                                <span class="font-medium text-darkbrown">Dekorasi, Lighting & Sound</span>
                                <span class="font-bold text-darkbrown">23% <span class="text-muted font-normal ml-1">Rp 27.600.000</span></span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2"><div class="bg-[#8B6A4F] h-2 rounded-full" style="width: 23%"></div></div>
                        </div>
                        <!-- Item 3 -->
                        <div>
                            <div class="flex justify-between text-sm mb-1.5">
                                <span class="font-medium text-darkbrown">Jasa Wedding Organizer & Kru Kru <span class="text-[9px] bg-[#FAF6F1] text-brown px-1.5 py-0.5 rounded ml-1 border border-peach">Nett Fee</span></span>
                                <span class="font-bold text-darkbrown">12% <span class="text-muted font-normal ml-1">Rp 14.400.000</span></span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2"><div class="bg-[#8B6A4F] h-2 rounded-full" style="width: 12%"></div></div>
                        </div>
                        <!-- Item 4 -->
                        <div>
                            <div class="flex justify-between text-sm mb-1.5">
                                <span class="font-medium text-darkbrown">Dokumentasi (Foto & Sinematografi)</span>
                                <span class="font-bold text-darkbrown">13% <span class="text-muted font-normal ml-1">Rp 15.600.000</span></span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2"><div class="bg-[#8B6A4F] h-2 rounded-full" style="width: 13%"></div></div>
                        </div>
                        <!-- Item 5 -->
                        <div>
                            <div class="flex justify-between text-sm mb-1.5">
                                <span class="font-medium text-darkbrown">Busana Pengantin & Tata Rias MUA</span>
                                <span class="font-bold text-darkbrown">10% <span class="text-muted font-normal ml-1">Rp 12.000.000</span></span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2"><div class="bg-[#8B6A4F] h-2 rounded-full" style="width: 10%"></div></div>
                        </div>
                    </div>
                    <p class="text-[9px] text-muted mt-6 leading-relaxed">*Telah mencakup cadangan dana darurat tak terduga 5% di dalam pos operasional WO.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= BANNER KONSULTASI ================= -->
    <section class="py-8 bg-white">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="bg-peach rounded-[2rem] p-8 lg:p-12 flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-hidden">
                <div class="w-full md:w-1/2 relative z-10">
                    <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-2">Konsultasi Terpandu Tanpa Biaya</p>
                    <h2 class="font-serif text-3xl lg:text-4xl text-darkbrown mb-4 leading-tight">Bingung Menyelaraskan Impian & Realita Anggaran?</h2>
                    <p class="text-sm text-muted mb-6 leading-relaxed">Diskusikan rancangan pernikahan Anda bersama kurator independen kami. Dapatkan audit estimasi pengeluaran secara objektif sebelum menandatangani kontrak apapun.</p>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('pelanggan.konsultasi') }}" class="bg-[#8B6A4F] hover:bg-darkbrown text-white font-medium py-3 px-6 rounded-xl transition-all shadow-sm text-sm flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Jadwalkan Konsultasi 30 Menit
                        </a>
                        <a href="{{ route('pelanggan.katalog') }}" class="bg-white hover:bg-gray-50 text-darkbrown font-medium py-3 px-6 rounded-xl transition-all shadow-sm text-sm border border-gray-200 flex items-center justify-center">
                            Eksplorasi Mandiri
                        </a>
                    </div>
                </div>
                <div class="w-full md:w-1/3 relative z-10">
                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-white/50">
                        <div class="flex items-center gap-2 mb-3">
                            <svg class="w-5 h-5 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span class="text-sm font-bold text-darkbrown">Jaminan Perlindungan Klien</span>
                        </div>
                        <p class="text-[10px] text-brown font-semibold mb-2 uppercase tracking-wider">Guarantee Policy 2025</p>
                        <p class="text-xs text-muted leading-relaxed">Semua kesepakatan lewat platform dilindungi rekening bersama (Escrow). Dana dicairkan per termin sesuai verifikasi progres fisik acara.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= PILIHAN PAKET MENARIK ================= -->
    <section class="py-16 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <p class="text-[10px] font-bold tracking-widest text-muted uppercase mb-2">Kurasi Pilihan Terbaik</p>
                    <h2 class="font-serif text-3xl lg:text-4xl text-darkbrown">Pilihan Paket Menarik</h2>
                </div>
                <a href="{{ route('pelanggan.katalog') }}" class="hidden md:flex items-center gap-1 text-sm font-medium text-darkbrown hover:text-brown transition-colors">
                    Jelajahi Semua Paket <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($featuredPackages as $package)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-gray-100 flex flex-col group">
                        <!-- Gambar Paket -->
                        <div class="relative h-56 overflow-hidden bg-cream">
                            @if($package->coverThumbnailUrl())
                                <img src="{{ $package->coverThumbnailUrl() }}" alt="{{ $package->name }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-peach/40 text-darkbrown font-serif text-lg px-4 text-center">
                                    {{ $package->name }}
                                </div>
                            @endif
                            
                            <!-- Badge Lokasi -->
                            <div class="absolute top-3 right-3 bg-darkbrown/80 backdrop-blur-sm text-white text-[9px] px-2.5 py-1 rounded-full shadow-sm">
                                {{ $package->location }}
                            </div>
                            
                            <!-- Badge Vendor -->
                            <div class="absolute bottom-3 left-3 bg-white/90 backdrop-blur-sm text-darkbrown text-[9px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm">
                                <svg class="w-3 h-3 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                {{ $package->vendor->brand_name }}
                            </div>
                        </div>
                        
                        <!-- Info Paket -->
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex justify-between items-center text-[9px] font-bold tracking-wider text-muted uppercase mb-2">
                                <span>{{ $package->duration_hours }} Jam Layanan</span>
                                <span class="flex items-center gap-1 text-darkbrown"><svg class="w-3 h-3 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> {{ $package->vendor->rating ?? '0.0' }} ({{ $package->vendor->review_count ?? '0' }})</span>
                            </div>
                            <h3 class="font-serif text-xl text-darkbrown mb-2">{{ $package->name }}</h3>
                            <p class="text-xs text-muted leading-relaxed mb-4 flex-1 line-clamp-2">{{ $package->description }}</p>
                            
                            <!-- Fasilitas & Harga -->
                            <div class="bg-[#FAF6F1] rounded-xl p-3 mb-4 space-y-1.5 border border-peach/50">
                                <div class="flex justify-between text-[11px] mb-2 pb-2 border-b border-brown/10">
                                    <span class="text-muted">Kapasitas Tamu:</span>
                                    <span class="font-bold text-darkbrown">{{ $package->guest_capacity }} Orang</span>
                                </div>
                                <div class="flex justify-between text-[11px]">
                                    <span class="text-muted">Harga Mulai:</span>
                                    <span class="font-bold text-darkbrown text-sm">Rp {{ number_format($package->base_price, 0, ',', '.') }}</span>
                                </div>
                                <!-- Fasilitas Icons -->
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    @if($package->has_catering) <span class="bg-green-50 text-green-700 text-[9px] px-2 py-0.5 rounded border border-green-200">Katering</span> @endif
                                    @if($package->has_decoration) <span class="bg-blue-50 text-blue-700 text-[9px] px-2 py-0.5 rounded border border-blue-200">Dekorasi</span> @endif
                                    @if($package->has_documentation) <span class="bg-purple-50 text-purple-700 text-[9px] px-2 py-0.5 rounded border border-purple-200">Dokumentasi</span> @endif
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="flex gap-2 mt-auto">
                                <a href="{{ route('pelanggan.pembanding') }}" class="flex-1 bg-[#FAF6F1] hover:bg-peach text-darkbrown text-xs font-medium py-2.5 rounded-lg transition-colors border border-peach text-center">
                                    Bandingkan
                                </a>
                                <a href="{{ route('pelanggan.paket.show', $package) }}" class="flex-1 bg-[#8B6A4F] hover:bg-darkbrown text-white text-xs font-medium py-2.5 rounded-lg transition-colors shadow-sm text-center">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10 bg-gray-50 rounded-2xl border border-dashed border-gray-300">
                        <p class="text-muted">Belum ada paket yang ditambahkan oleh vendor.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection