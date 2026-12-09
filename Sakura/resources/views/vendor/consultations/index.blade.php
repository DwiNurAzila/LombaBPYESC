@extends('layouts.vendor')

@section('title', 'Konsultasi Pelanggan - Sakura Vendor')

@section('content')
    <div class="mb-6">
        <h1 class="font-serif text-3xl text-darkbrown">Daftar Konsultasi</h1>
        <p class="text-sm text-muted mt-1">Terima atau tolak pengajuan konsultasi dalam 2x24 jam sebelum otomatis kedaluwarsa.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('error') }}</div>
    @endif

    <div class="space-y-4">
        @forelse($consultations as $consultation)
            @php
                $isConflict = in_array($consultation->event_date->format('Y-m-d'), $bookedDates, true);
            @endphp
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase
                            {{ $consultation->status === 'accepted' ? 'bg-green-100 text-green-700' : ($consultation->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                            {{ $consultation->status }}
                        </span>
                        <span class="text-xs text-muted">Tanggal Acara: <strong>{{ $consultation->event_date->format('d M Y') }}</strong></span>
                        @if($isConflict && $consultation->status === 'pending')
                            <span class="bg-red-100 text-red-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">
                                ⚠ Bentrok Jadwal Terkonfirmasi
                            </span>
                        @endif
                    </div>
                    <h2 class="font-serif text-xl text-darkbrown">{{ $consultation->user->name }} — {{ $consultation->package?->name ?? 'Konsultasi' }}</h2>
                    <p class="text-xs text-muted">"{{ Str::limit($consultation->initial_message, 120) }}"</p>
                </div>

                <div class="flex items-center gap-2">
                    @if($consultation->transaction)
                        <a href="{{ route('vendor.transactions.show', $consultation->transaction) }}" class="bg-cream border border-peach text-darkbrown text-xs font-semibold px-4 py-2 rounded-xl">
                            Rincian & Transaksi
                        </a>
                    @endif
                    <a href="{{ route('vendor.consultations.show', $consultation) }}" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-4 py-2 rounded-xl">
                        Buka Detail & Chat →
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl p-10 text-center border border-dashed border-gray-300">
                <p class="text-sm text-muted">Belum ada pengajuan konsultasi masuk.</p>
            </div>
        @endforelse
    </div>
@endsection
