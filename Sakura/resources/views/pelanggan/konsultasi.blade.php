@extends('layouts.public')

@section('title', 'Konsultasi Saya - Sakura')

@section('content')
<div class="max-w-6xl mx-auto px-4 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif text-3xl text-darkbrown">Konsultasi Saya</h1>
            <p class="text-sm text-muted mt-1">Ajukan konsultasi dari halaman detail paket dan pantau respons vendor di sini.</p>
        </div>
        <a href="{{ route('pelanggan.katalog') }}" class="bg-brown hover:bg-darkbrown text-white text-sm font-medium px-5 py-2.5 rounded-xl text-center">
            + Cari Paket untuk Konsultasi
        </a>
    </div>

    <div class="space-y-4">
        @forelse($consultations as $consultation)
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase
                            {{ $consultation->status === 'accepted' ? 'bg-green-100 text-green-700' : ($consultation->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                            {{ $consultation->status }}
                        </span>
                        <span class="text-xs text-muted">Tanggal Acara: <strong>{{ $consultation->event_date->format('d M Y') }}</strong></span>
                    </div>
                    <h2 class="font-serif text-xl text-darkbrown">{{ $consultation->package?->name ?? 'Konsultasi Umum' }}</h2>
                    <p class="text-xs text-muted">{{ $consultation->vendorProfile->brand_name }} • "{{ Str::limit($consultation->initial_message, 100) }}"</p>
                    @if($consultation->status === 'rejected' && $consultation->rejection_reason)
                        <p class="text-xs text-red-600 mt-1">Alasan ditolak: {{ $consultation->rejection_reason }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    @if($consultation->transaction)
                        <a href="{{ route('pelanggan.transaksi.show', $consultation->transaction) }}" class="bg-cream border border-peach text-darkbrown text-xs font-semibold px-4 py-2 rounded-xl hover:bg-peach">
                            Lihat Transaksi
                        </a>
                    @endif
                    <a href="{{ route('pelanggan.konsultasi.show', $consultation) }}" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-4 py-2 rounded-xl">
                        Buka Chat & Detail
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-cream rounded-2xl p-10 text-center border border-dashed border-brown/20">
                <p class="text-sm text-muted">Belum ada pengajuan konsultasi. Pilih paket di katalog untuk memulai.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
