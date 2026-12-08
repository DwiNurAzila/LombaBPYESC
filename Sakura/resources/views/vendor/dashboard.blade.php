@extends('layouts.vendor')

@section('title', 'Dashboard Vendor - Sakura')

@section('content')
@php
    $status = $vendor?->verification_status ?? \App\Enums\VendorVerificationStatus::UNVERIFIED;
@endphp

    <div class="mb-6">
        <h1 class="font-serif text-3xl text-darkbrown">Dashboard Mitra Vendor</h1>
        <p class="text-sm text-muted mt-1">Selamat datang, {{ Auth::user()->name }} ({{ $vendor?->brand_name ?? 'Perusahaan Anda' }}).</p>
    </div>

    <!-- Banner Status Validasi Perusahaan -->
    @if($status === \App\Enums\VendorVerificationStatus::UNVERIFIED)
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-amber-800 mb-1">Status: Unverified</p>
                <h2 class="font-serif text-xl text-amber-900">Lengkapi Validasi Perusahaan Anda</h2>
                <p class="text-sm text-amber-800/80 mt-1">Menu CRUD Paket dan Konsultasi masih <strong>terkunci</strong>. Unggah dokumen wajib perusahaan agar admin dapat menyetujui akun Anda.</p>
            </div>
            <a href="{{ route('vendor.onboarding') }}" class="bg-brown hover:bg-darkbrown text-white text-sm font-medium px-6 py-3 rounded-xl transition-colors whitespace-nowrap text-center">
                Buka Validasi Perusahaan →
            </a>
        </div>
    @elseif($status === \App\Enums\VendorVerificationStatus::PENDING)
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-blue-800 mb-1">Status: Pending</p>
                <h2 class="font-serif text-xl text-blue-900">Dokumen Sedang Ditinjau Admin</h2>
                <p class="text-sm text-blue-800/80 mt-1">Pengajuan validasi perusahaan Anda sedang diperiksa. Menu CRUD Paket akan otomatis terbuka setelah disetujui.</p>
            </div>
            <a href="{{ route('vendor.onboarding') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-3 rounded-xl transition-colors whitespace-nowrap text-center">
                Lihat Status Pengajuan
            </a>
        </div>
    @elseif($status === \App\Enums\VendorVerificationStatus::REJECTED)
        <div class="bg-red-50 border border-red-200 rounded-2xl p-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-red-800 mb-1">Status: Rejected</p>
                <h2 class="font-serif text-xl text-red-900">Pengajuan Validasi Ditolak</h2>
                <p class="text-sm text-red-800 mt-1"><strong>Alasan:</strong> {{ $vendor?->rejection_reason ?? 'Dokumen tidak memenuhi syarat.' }}</p>
            </div>
            <a href="{{ route('vendor.onboarding') }}" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-6 py-3 rounded-xl transition-colors whitespace-nowrap text-center">
                Ajukan Ulang Dokumen →
            </a>
        </div>
    @else
        <div class="bg-green-50 border border-green-200 rounded-2xl p-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-green-800 mb-1">Status: Approved</p>
                <h2 class="font-serif text-xl text-green-900">Perusahaan Terverifikasi</h2>
                <p class="text-sm text-green-800/80 mt-1">Semua fitur mitra termasuk CRUD Paket dan Konsultasi telah aktif.</p>
            </div>
            <a href="{{ route('vendor.packages.index') }}" class="bg-green-700 hover:bg-green-800 text-white text-sm font-medium px-6 py-3 rounded-xl transition-colors whitespace-nowrap text-center">
                Kelola Paket Layanan →
            </a>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <p class="text-xs text-muted uppercase font-semibold">Status Verifikasi</p>
            <p class="text-2xl font-serif text-darkbrown mt-2">{{ $status->label() }}</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <p class="text-xs text-muted uppercase font-semibold">Total Paket</p>
            <p class="text-2xl font-serif text-darkbrown mt-2">{{ $vendor?->packages()->count() ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <p class="text-xs text-muted uppercase font-semibold">Akses CRUD Paket</p>
            <p class="text-2xl font-serif {{ $vendor?->isApproved() ? 'text-green-700' : 'text-red-600' }} mt-2">
                {{ $vendor?->isApproved() ? 'Terbuka' : 'Terkunci' }}
            </p>
        </div>
    </div>
@endsection
