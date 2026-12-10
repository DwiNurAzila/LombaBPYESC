@extends('layouts.vendor')

@section('title', 'Dashboard Vendor - Sakura')

@section('content')
@php
    $status = $vendor?->verification_status ?? \App\Enums\VendorVerificationStatus::UNVERIFIED;
    $isApproved = $vendor?->isApproved() ?? false;
    $totalPackages = $vendor?->packages()->count() ?? 0;
    $totalPortfolios = $vendor?->portfolios()->count() ?? 0;
    $pendingPayments = $vendor ? $vendor->pendingPaymentsCount() : 0;
@endphp

    <!-- Hero Welcome Banner -->
    <div class="mb-7 rounded-3xl bg-gradient-to-r from-[#FDF4EC] via-white to-[#FBECE2] p-6 sm:p-7 border border-brown/15 shadow-[0_10px_30px_-10px_rgba(74,53,37,0.08)] flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div class="flex items-center gap-4 min-w-0">
            @if($vendor?->logoUrl())
                <img src="{{ $vendor->logoUrl() }}" alt="{{ $vendor->brand_name }}" class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover border-2 border-white shadow-sm bg-white shrink-0">
            @else
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-darkbrown text-white font-serif text-xl font-bold flex items-center justify-center shrink-0 shadow-sm">
                    {{ strtoupper(mb_substr($vendor?->brand_name ?? Auth::user()->name, 0, 2)) }}
                </div>
            @endif
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-brown">Portal Mitra Vendor</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                        {{ $isApproved ? 'bg-emerald-100 text-emerald-800' : ($status->value === 'pending' ? 'bg-blue-100 text-blue-800' : ($status->value === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                        {{ $status->value }}
                    </span>
                </div>
                <h1 class="font-serif text-2xl sm:text-3xl text-darkbrown truncate">
                    Selamat Datang, {{ $vendor?->brand_name ?? Auth::user()->name }}
                </h1>
                <p class="text-xs sm:text-sm text-muted mt-0.5 truncate">
                    Penanggung Jawab: <strong class="text-darkbrown">{{ Auth::user()->name }}</strong>
                    @if($vendor?->address) • {{ $vendor->address }} @endif
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            @if($isApproved)
                <a href="{{ route('vendor.packages.create') }}"
                   class="bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-colors shadow-xs inline-flex items-center gap-1.5">
                    <span>+ Tambah Paket</span>
                </a>
                <a href="{{ route('vendor.portfolios.create') }}"
                   class="bg-white hover:bg-[#FAF5EF] border border-brown/20 text-darkbrown text-xs font-semibold px-4 py-2.5 rounded-xl transition-colors inline-flex items-center gap-1.5">
                    <span>+ Upload Portofolio</span>
                </a>
            @else
                <a href="{{ route('vendor.onboarding') }}"
                   class="bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition-colors shadow-xs">
                    Lengkapi Validasi Perusahaan →
                </a>
            @endif
        </div>
    </div>

    <!-- Banner Status Verifikasi -->
    @if($status === \App\Enums\VendorVerificationStatus::UNVERIFIED)
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 mb-7 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800 mb-1">Perlu Verifikasi Perusahaan</p>
                <h2 class="font-serif text-xl text-amber-950">Lengkapi Validasi Perusahaan Anda</h2>
                <p class="text-sm text-amber-800/90 mt-1">Menu CRUD Paket dan Konsultasi masih <strong>terkunci</strong>. Unggah dokumen wajib perusahaan agar admin dapat menyetujui akun Anda.</p>
            </div>
            <a href="{{ route('vendor.onboarding') }}" class="bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold px-5 py-3 rounded-xl transition-colors whitespace-nowrap text-center">
                Buka Validasi Perusahaan →
            </a>
        </div>
    @elseif($status === \App\Enums\VendorVerificationStatus::PENDING)
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 mb-7 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-blue-800 mb-1">Menunggu Persetujuan Admin</p>
                <h2 class="font-serif text-xl text-blue-950">Dokumen Sedang Ditinjau Admin</h2>
                <p class="text-sm text-blue-800/90 mt-1">Pengajuan validasi perusahaan Anda sedang diperiksa. Menu CRUD Paket akan otomatis terbuka setelah disetujui.</p>
            </div>
            <a href="{{ route('vendor.onboarding') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-5 py-3 rounded-xl transition-colors whitespace-nowrap text-center">
                Lihat Status Pengajuan
            </a>
        </div>
    @elseif($status === \App\Enums\VendorVerificationStatus::REJECTED)
        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-5 mb-7 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-rose-800 mb-1">Pengajuan Ditolak</p>
                <h2 class="font-serif text-xl text-rose-950">Perlu Pengajuan Ulang Dokumen</h2>
                <p class="text-sm text-rose-800 mt-1"><strong>Alasan:</strong> {{ $vendor?->rejection_reason ?? 'Dokumen tidak memenuhi syarat.' }}</p>
            </div>
            <a href="{{ route('vendor.onboarding') }}" class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold px-5 py-3 rounded-xl transition-colors whitespace-nowrap text-center">
                Ajukan Ulang Dokumen →
            </a>
        </div>
    @endif

    <!-- 4 Kartu Metrik Eksekutif -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-7">
        <div class="bg-white rounded-3xl p-5 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-muted">Konsultasi Baru</p>
                    <p class="text-3xl font-serif font-bold text-darkbrown mt-2">{{ $newConsultationsCount ?? 0 }}</p>
                </div>
                <span class="w-10 h-10 rounded-2xl bg-[#FDF2EA] text-brown flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </span>
            </div>
            <div class="mt-4 pt-3 border-t border-brown/10 flex items-center justify-between text-xs">
                <span class="text-muted">Menunggu respons</span>
                @if($isApproved)
                    <a href="{{ route('vendor.consultations.index') }}" class="font-semibold text-brown hover:underline">Lihat →</a>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-muted">Pesanan Aktif</p>
                    <p class="text-3xl font-serif font-bold text-darkbrown mt-2">{{ $upcomingSchedulesCount ?? 0 }}</p>
                </div>
                <span class="w-10 h-10 rounded-2xl bg-[#FDF2EA] text-brown flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
            </div>
            <div class="mt-4 pt-3 border-t border-brown/10 flex items-center justify-between text-xs">
                <span class="text-muted">{{ $pendingPayments }} menunggu konfirmasi bayar</span>
                @if($isApproved)
                    <a href="{{ route('vendor.schedules.index') }}" class="font-semibold text-brown hover:underline">Jadwal →</a>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-muted">Katalog &amp; Portofolio</p>
                    <p class="text-3xl font-serif font-bold text-darkbrown mt-2">{{ $totalPackages }} <span class="text-base font-sans font-normal text-muted">Paket</span></p>
                </div>
                <span class="w-10 h-10 rounded-2xl bg-[#FDF2EA] text-brown flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </span>
            </div>
            <div class="mt-4 pt-3 border-t border-brown/10 flex items-center justify-between text-xs">
                <span class="text-muted">{{ $totalPortfolios }} Album Portofolio</span>
                @if($isApproved)
                    <a href="{{ route('vendor.packages.index') }}" class="font-semibold text-brown hover:underline">Kelola →</a>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-muted">Rating Mitra</p>
                    <p class="text-3xl font-serif font-bold text-darkbrown mt-2">
                        <span class="text-amber-500">★</span> {{ number_format($vendor?->rating ?? 0, 1) }}
                    </p>
                </div>
                <span class="w-10 h-10 rounded-2xl bg-[#FDF2EA] text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </span>
            </div>
            <div class="mt-4 pt-3 border-t border-brown/10 flex items-center justify-between text-xs">
                <span class="text-muted">{{ $vendor?->review_count ?? 0 }} Ulasan Pelanggan</span>
                @if($isApproved)
                    <a href="{{ route('vendor.reviews.index') }}" class="font-semibold text-brown hover:underline">Ulasan →</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Workspace 2 Kolom: Pesanan Mendatang & Aksi Cepat -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)]">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="font-serif text-xl text-darkbrown">Agenda Pesanan Mendatang</h2>
                    <p class="text-xs text-muted mt-0.5">Jadwal acara pengantin yang perlu dipersiapkan tim Anda.</p>
                </div>
                @if($isApproved)
                    <a href="{{ route('vendor.schedules.index') }}" class="text-xs font-semibold text-brown hover:underline">Lihat Semua →</a>
                @endif
            </div>

            @if(($upcomingSchedules ?? collect())->isNotEmpty())
                <div class="space-y-3">
                    @foreach($upcomingSchedules as $schedule)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 bg-[#FAF6F1] hover:bg-[#FDF2EA] rounded-2xl border border-brown/10 transition-colors">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-12 h-12 rounded-xl bg-white border border-brown/15 flex flex-col items-center justify-center shrink-0">
                                    <span class="text-sm font-bold text-darkbrown leading-none">{{ $schedule->event_date->format('d') }}</span>
                                    <span class="text-[10px] font-semibold uppercase text-brown mt-0.5">{{ $schedule->event_date->format('M') }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-darkbrown truncate">{{ $schedule->transaction->user->name }}</p>
                                    <p class="text-xs text-muted truncate">
                                        {{ $schedule->transaction->transaction_code }} • {{ $schedule->event_date->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('vendor.transactions.show', $schedule->transaction) }}"
                               class="bg-white hover:bg-brown hover:text-white border border-brown/20 text-darkbrown text-xs font-semibold px-4 py-2 rounded-xl transition-colors text-center shrink-0">
                                Buka Pesanan →
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl bg-[#FAF6F1] border border-dashed border-brown/20 p-8 text-center">
                    <p class="font-serif text-lg text-darkbrown mb-1">Belum Ada Agenda Terjadwal</p>
                    <p class="text-xs text-muted">Pesanan yang telah menyepakati rincian biaya dan tanggal akan tampil di sini.</p>
                </div>
            @endif
        </div>

        <!-- Panel Aksi Cepat -->
        <div class="bg-white rounded-3xl p-6 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)]">
            <h2 class="font-serif text-xl text-darkbrown mb-1">Aksi Cepat Mitra</h2>
            <p class="text-xs text-muted mb-4">Navigasi cepat ke pengelolaan harian studio Anda.</p>

            <div class="space-y-2.5 text-xs font-semibold">
                <a href="{{ route('vendor.onboarding') }}" class="flex items-center justify-between p-3 rounded-2xl bg-[#FAF6F1] hover:bg-[#FDF2EA] border border-brown/10 text-darkbrown transition-colors">
                    <span>Profil, Logo &amp; Banner Studio</span>
                    <span class="text-brown">→</span>
                </a>
                @if($isApproved)
                    <a href="{{ route('vendor.packages.index') }}" class="flex items-center justify-between p-3 rounded-2xl bg-[#FAF6F1] hover:bg-[#FDF2EA] border border-brown/10 text-darkbrown transition-colors">
                        <span>Kelola Paket &amp; Galeri</span>
                        <span class="text-brown">→</span>
                    </a>
                    <a href="{{ route('vendor.portfolios.index') }}" class="flex items-center justify-between p-3 rounded-2xl bg-[#FAF6F1] hover:bg-[#FDF2EA] border border-brown/10 text-darkbrown transition-colors">
                        <span>Kelola Album Portofolio</span>
                        <span class="text-brown">→</span>
                    </a>
                    <a href="{{ route('vendor.transactions.index') }}" class="flex items-center justify-between p-3 rounded-2xl bg-[#FAF6F1] hover:bg-[#FDF2EA] border border-brown/10 text-darkbrown transition-colors">
                        <span>Transaksi &amp; Konfirmasi Bayar</span>
                        <span class="text-brown">→</span>
                    </a>
                    <a href="{{ route('vendor.calendar.index') }}" class="flex items-center justify-between p-3 rounded-2xl bg-[#FAF6F1] hover:bg-[#FDF2EA] border border-brown/10 text-darkbrown transition-colors">
                        <span>Atur Kalender Ketersediaan</span>
                        <span class="text-brown">→</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
