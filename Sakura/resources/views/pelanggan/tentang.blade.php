@extends('layouts.public')

@section('title', 'Tentang Kami - Sakura')

@section('content')
    @php
        $minPrice = $stats['min_price'] ?: 0;
        $maxPrice = $stats['max_price'] ?: 0;
        $totalPackages = max($stats['catalog_packages'], 1);
        $million = fn ($value) => 'Rp ' . rtrim(rtrim(number_format($value / 1000000, 1, ',', '.'), '0'), ',') . ' jt';
        $coverage = [
            'Katering' => $serviceCoverage['catering'],
            'Dekorasi' => $serviceCoverage['decoration'],
            'Dokumentasi' => $serviceCoverage['documentation'],
        ];
    @endphp

    <!-- ================= HERO ================= -->
    <section class="relative overflow-hidden bg-cream border-b border-brown/10">
        <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-peach/60 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-20 w-80 h-80 rounded-full bg-brown/10 blur-3xl"></div>

        <div class="relative max-w-5xl mx-auto px-4 lg:px-8 py-16 lg:py-24 text-center">
            <p class="text-[10px] font-bold tracking-[0.25em] text-brown uppercase mb-4">Tentang Sakura</p>
            <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl text-darkbrown leading-tight mb-6">
                Pernikahan yang jujur,<br><span class="italic font-light">terukur, dan berpijak tradisi.</span>
            </h1>
            <p class="text-sm lg:text-base text-muted leading-relaxed max-w-2xl mx-auto mb-9">
                SAKURA adalah ruang temu calon pengantin dengan penyedia jasa pernikahan terverifikasi.
                Kami tidak menjual janji: setiap vendor melewati validasi dokumen, setiap harga
                dipublikasikan terbuka, dan setiap paket dapat dibandingkan berdampingan
                sebelum Anda memutuskan.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('pelanggan.katalog') }}" class="w-full sm:w-auto bg-[#8B6A4F] hover:bg-darkbrown text-white text-sm font-medium py-3 px-6 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                    Jelajahi Katalog Paket
                </a>
                <a href="{{ route('pelanggan.konsultasi') }}" class="w-full sm:w-auto bg-white hover:bg-gray-50 text-darkbrown text-sm font-medium py-3 px-6 rounded-xl transition-all shadow-sm border border-brown/20 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Jadwalkan Konsultasi
                </a>
            </div>
        </div>
    </section>

    <!-- ================= STATISTIK LIVE ================= -->
    <section class="bg-white py-10 lg:py-14">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <p class="text-[10px] font-bold tracking-[0.2em] text-muted uppercase text-center mb-6">Angka yang berjalan hari ini</p>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-2xl border border-peach bg-[#FDF8F0] p-5 lg:p-6">
                    <p class="font-serif text-3xl lg:text-4xl text-darkbrown">{{ number_format($stats['verified_vendors'], 0, ',', '.') }}</p>
                    <p class="text-[11px] font-semibold text-darkbrown mt-1">Vendor terverifikasi</p>
                    <p class="text-[10px] text-muted mt-1 leading-relaxed">Lolos validasi dokumen usaha &amp; identitas oleh admin.</p>
                </div>
                <div class="rounded-2xl border border-peach bg-[#FDF8F0] p-5 lg:p-6">
                    <p class="font-serif text-3xl lg:text-4xl text-darkbrown">{{ number_format($stats['catalog_packages'], 0, ',', '.') }}</p>
                    <p class="text-[11px] font-semibold text-darkbrown mt-1">Paket aktif di katalog</p>
                    <p class="text-[10px] text-muted mt-1 leading-relaxed">Tersebar di {{ $stats['locations'] }} lokasi dan {{ $stats['categories'] }} kategori.</p>
                </div>
                <div class="rounded-2xl border border-peach bg-[#FDF8F0] p-5 lg:p-6">
                    <p class="font-serif text-3xl lg:text-4xl text-darkbrown">{{ number_format($stats['reviews'], 0, ',', '.') }}</p>
                    <p class="text-[11px] font-semibold text-darkbrown mt-1">Ulasan pengantin</p>
                    <p class="text-[10px] text-muted mt-1 leading-relaxed">Rata-rata penilaian {{ number_format($stats['average_rating'], 1, ',', '.') }} / 5 dari vendor terverifikasi.</p>
                </div>
                <div class="rounded-2xl border border-peach bg-[#FDF8F0] p-5 lg:p-6">
                    <p class="font-serif text-3xl lg:text-4xl text-darkbrown">{{ $stats['inspirations'] }}</p>
                    <p class="text-[11px] font-semibold text-darkbrown mt-1">Referensi inspirasi</p>
                    <p class="text-[10px] text-muted mt-1 leading-relaxed">Kurasi tema, palet warna, dan estimasi anggaran.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= CERITA & NILAI ================= -->
    <section class="py-16 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            <div>
                <p class="text-[10px] font-bold tracking-[0.2em] text-brown uppercase mb-3">Mengapa kami hadir</p>
                <h2 class="font-serif text-3xl lg:text-4xl text-darkbrown leading-tight mb-5">
                    Persiapan pernikahan seharusnya tidak menuntut Anda menebak apa pun.
                </h2>
                <div class="space-y-4 text-sm text-muted leading-relaxed">
                    <p>
                        Rencana pernikahan sering runtuh bukan karena kurang dana, melainkan karena
                        informasi yang tidak simetris: harga yang berubah saat negosiasi, fasilitas
                        yang tidak tercantum, dan vendor yang sulit dibuktikan rekam jejaknya.
                    </p>
                    <p>
                        SAKURA dibangun untuk menutup celah itu. Kami mengubah persiapan pernikahan
                        menjadi data yang bisa dibaca: rincian biaya per komponen, daftar fasilitas
                        yang termasuk dan tidak termasuk, kapasitas tamu, hingga status verifikasi
                        setiap mitra.
                    </p>
                    <p>
                        Dengan begitu, keputusan Anda berdiri di atas perbandingan yang setara —
                        bukan pada kesan pertama di ruang pamer.
                    </p>
                </div>

                <div class="mt-8 rounded-2xl bg-[#FAF6F1] border border-peach p-6">
                    <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-2">Rentang anggaran terpublikasi</p>
                    <p class="font-serif text-2xl text-darkbrown">
                        {{ $minPrice ? $million($minPrice) : '—' }}
                        <span class="text-muted font-sans text-sm">s.d.</span>
                        {{ $maxPrice ? $million($maxPrice) : '—' }}
                    </p>
                    <div class="mt-4 h-2 rounded-full bg-peach relative overflow-hidden">
                        <div class="absolute inset-y-0 left-0 right-0 bg-gradient-to-r from-[#C9A98B] via-[#8C6A4F] to-[#5C4033] opacity-80"></div>
                    </div>
                    <div class="flex justify-between text-[10px] text-muted mt-2">
                        <span>Paket paling ringkas</span>
                        <span>Paket paling lengkap</span>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-[0_4px_20px_-6px_rgba(0,0,0,0.08)] p-6 flex gap-4">
                    <div class="w-11 h-11 rounded-xl bg-peach flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-lg text-darkbrown mb-1.5">Harga terbuka, tanpa mark-up</h3>
                        <p class="text-xs text-muted leading-relaxed">
                            Nilai yang Anda lihat adalah nilai yang dibayarkan. Platform tidak menambahkan
                            komisi terselubung di atas harga vendor.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-[0_4px_20px_-6px_rgba(0,0,0,0.08)] p-6 flex gap-4">
                    <div class="w-11 h-11 rounded-xl bg-peach flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-lg text-darkbrown mb-1.5">Verifikasi sebelum tampil</h3>
                        <p class="text-xs text-muted leading-relaxed">
                            Paket hanya muncul di katalog setelah vendor berstatus terverifikasi dan
                            paketnya dinyatakan aktif — bukan sekadar mendaftar.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-[0_4px_20px_-6px_rgba(0,0,0,0.08)] p-6 flex gap-4">
                    <div class="w-11 h-11 rounded-xl bg-peach flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-lg text-darkbrown mb-1.5">Menghormati pakem &amp; adat</h3>
                        <p class="text-xs text-muted leading-relaxed">
                            Kategori Intimate &amp; Akad, Royal Ballroom, hingga Outdoor Garden disusun agar
                            kebutuhan tradisi tetap terbaca sebagai anggaran yang terencana.
                        </p>
                    </div>
                </div>

                <a href="{{ route('pelanggan.vendors') }}" class="flex items-center justify-between bg-darkbrown hover:bg-[#4a3329] text-white rounded-2xl p-6 transition-colors group">
                    <div>
                        <p class="text-[10px] font-bold tracking-widest uppercase text-white/60 mb-1">Direktori mitra</p>
                        <p class="font-serif text-lg">Kenali vendor di balik setiap paket</p>
                    </div>
                    <svg class="w-5 h-5 text-white/70 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ================= EMPAT PILAR LAYANAN ================= -->
    <section class="py-16 lg:py-24 bg-[#FDF8F0] border-y border-brown/10">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="text-[10px] font-bold tracking-[0.2em] text-muted uppercase mb-3">Pilar Solusi Sakura</p>
                <h2 class="font-serif text-3xl lg:text-4xl text-darkbrown leading-tight mb-4">
                    Empat layanan kunci berbasis<br class="hidden lg:block"> rekayasa informasi
                </h2>
                <p class="text-sm text-muted leading-relaxed">
                    Kami membedah kerumitan persiapan pernikahan menjadi fitur yang intuitif, adil,
                    dan menjunjung kejujuran komersial bagi kedua belah pihak.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <a href="{{ route('pelanggan.vendors') }}" class="group bg-white rounded-2xl p-6 shadow-[0_4px_20px_-6px_rgba(0,0,0,0.08)] border border-gray-100 flex flex-col hover:-translate-y-1 hover:shadow-lg transition-all">
                    <div class="w-11 h-11 rounded-xl bg-peach flex items-center justify-center mb-5">
                        <svg class="w-5 h-5 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="font-serif text-lg text-darkbrown leading-snug mb-2">Direktori Vendor Terverifikasi</h3>
                    <p class="text-xs text-muted leading-relaxed flex-1">
                        Kurasi mitra berdasarkan legalitas usaha, portofolio, dan rekam jejak ulasan pengantin sebelumnya.
                    </p>
                    <div class="flex items-center justify-between mt-5 pt-4 border-t border-gray-100">
                        <span class="text-[10px] font-bold tracking-wider uppercase text-muted">{{ $stats['verified_vendors'] }} mitra</span>
                        <span class="text-brown group-hover:translate-x-1 transition-transform">&rarr;</span>
                    </div>
                </a>

                <a href="{{ route('pelanggan.kalkulator') }}" class="group bg-white rounded-2xl p-6 shadow-[0_4px_20px_-6px_rgba(0,0,0,0.08)] border border-gray-100 flex flex-col hover:-translate-y-1 hover:shadow-lg transition-all">
                    <div class="w-11 h-11 rounded-xl bg-peach flex items-center justify-center mb-5">
                        <svg class="w-5 h-5 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 7h6M9 11h6M9 15h3M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
                    </div>
                    <h3 class="font-serif text-lg text-darkbrown leading-snug mb-2">Kalkulator Anggaran Dinamis</h3>
                    <p class="text-xs text-muted leading-relaxed flex-1">
                        Simulasi real-time berdasarkan jumlah tamu, jenis venue, dan proporsi kebutuhan tiap komponen acara.
                    </p>
                    <div class="flex items-center justify-between mt-5 pt-4 border-t border-gray-100">
                        <span class="text-[10px] font-bold tracking-wider uppercase text-muted">Simulasi instan</span>
                        <span class="text-brown group-hover:translate-x-1 transition-transform">&rarr;</span>
                    </div>
                </a>

                <a href="{{ route('pelanggan.pembanding') }}" class="group bg-white rounded-2xl p-6 shadow-[0_4px_20px_-6px_rgba(0,0,0,0.08)] border border-gray-100 flex flex-col hover:-translate-y-1 hover:shadow-lg transition-all">
                    <div class="w-11 h-11 rounded-xl bg-peach flex items-center justify-center mb-5">
                        <svg class="w-5 h-5 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 5h6v14H3zM15 5h6v14h-6zM9 12h6"/></svg>
                    </div>
                    <h3 class="font-serif text-lg text-darkbrown leading-snug mb-2">Matriks Pembanding Paket</h3>
                    <p class="text-xs text-muted leading-relaxed flex-1">
                        Bandingkan fasilitas, rincian biaya, serta daftar include/exclude hingga tiga paket dalam satu tampilan.
                    </p>
                    <div class="flex items-center justify-between mt-5 pt-4 border-t border-gray-100">
                        <span class="text-[10px] font-bold tracking-wider uppercase text-muted">Audit granular</span>
                        <span class="text-brown group-hover:translate-x-1 transition-transform">&rarr;</span>
                    </div>
                </a>

                <a href="{{ route('pelanggan.konsultasi') }}" class="group bg-white rounded-2xl p-6 shadow-[0_4px_20px_-6px_rgba(0,0,0,0.08)] border border-gray-100 flex flex-col hover:-translate-y-1 hover:shadow-lg transition-all">
                    <div class="w-11 h-11 rounded-xl bg-peach flex items-center justify-center mb-5">
                        <svg class="w-5 h-5 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2zm5-3l2 2 4-4"/></svg>
                    </div>
                    <h3 class="font-serif text-lg text-darkbrown leading-snug mb-2">Konsultasi &amp; Booking Langsung</h3>
                    <p class="text-xs text-muted leading-relaxed flex-1">
                        Ajukan pertemuan dengan vendor pilihan Anda langsung dari halaman paket, tanpa perantara dan tanpa biaya tambahan.
                    </p>
                    <div class="flex items-center justify-between mt-5 pt-4 border-t border-gray-100">
                        <span class="text-[10px] font-bold tracking-wider uppercase text-muted">0% fee</span>
                        <span class="text-brown group-hover:translate-x-1 transition-transform">&rarr;</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- ================= CTA ================= -->
    <section class="py-16 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="bg-darkbrown rounded-[2rem] px-6 py-12 lg:px-16 lg:py-16 text-center relative overflow-hidden">
                <div class="absolute -top-16 -right-10 w-56 h-56 rounded-full bg-white/5"></div>
                <div class="absolute -bottom-20 -left-10 w-64 h-64 rounded-full bg-white/5"></div>
                <div class="relative">
                    <p class="text-[10px] font-bold tracking-[0.25em] uppercase text-white/50 mb-3">Mulai dari data, bukan dugaan</p>
                    <h2 class="font-serif text-3xl lg:text-4xl text-white leading-tight mb-4">
                        Bandingkan dulu, baru berkomitmen.
                    </h2>
                    <p class="text-sm text-white/70 max-w-xl mx-auto leading-relaxed mb-8">
                        Telusuri {{ $stats['catalog_packages'] }} paket aktif dari {{ $stats['verified_vendors'] }} vendor
                        terverifikasi, lalu ajukan konsultasi hanya pada paket yang benar-benar sesuai rencana Anda.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                        <a href="{{ route('pelanggan.katalog') }}" class="w-full sm:w-auto bg-white hover:bg-[#FAF6F1] text-darkbrown text-sm font-medium py-3 px-6 rounded-xl transition-all">
                            Lihat Katalog Paket
                        </a>
                        <a href="{{ route('pelanggan.pembanding') }}" class="w-full sm:w-auto border border-white/30 hover:bg-white/10 text-white text-sm font-medium py-3 px-6 rounded-xl transition-all">
                            Buka Matriks Pembanding
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
