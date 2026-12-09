@extends('layouts.public')

@section('title', 'Daftar Vendor Terverifikasi - Sakura')

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    <h1 class="font-serif text-3xl text-darkbrown mb-2">Vendor Terverifikasi</h1>
    <p class="text-sm text-muted mb-8">Mitra Wedding Organizer yang telah lulus validasi dokumen resmi oleh admin Sakura.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($vendors as $vendor)
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-2">
                        <h2 class="font-serif text-xl text-darkbrown">{{ $vendor->brand_name }}</h2>
                        <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full">Terverifikasi</span>
                    </div>
                    <p class="text-xs text-amber-600 font-semibold mb-3">★ {{ number_format($vendor->rating ?? 0, 1) }} ({{ $vendor->review_count ?? 0 }} ulasan) • {{ $vendor->packages_count }} Paket Aktif</p>
                    <p class="text-xs text-muted mb-4">{{ $vendor->description ?? $vendor->address }}</p>
                </div>
                <a href="{{ route('pelanggan.vendors.show', $vendor) }}" class="bg-cream hover:bg-peach text-darkbrown text-xs font-semibold py-2.5 px-4 rounded-xl text-center transition-colors">
                    Lihat Profil & Paket →
                </a>
            </div>
        @empty
            <p class="text-muted text-sm">Belum ada vendor terverifikasi.</p>
        @endforelse
    </div>
</div>
@endsection
