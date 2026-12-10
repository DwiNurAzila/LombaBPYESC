@extends('layouts.vendor')

@section('title', 'Konsultasi Pelanggan - Sakura Vendor')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl text-darkbrown">Konsultasi &amp; Chat Pelanggan</h1>
            <p class="text-sm text-muted mt-1">Respons pengajuan konsultasi dalam 2x24 jam sebelum otomatis kedaluwarsa.</p>
        </div>
        <span class="px-3.5 py-1.5 rounded-full bg-white border border-brown/15 text-xs font-semibold text-darkbrown shadow-2xs self-start sm:self-auto">
            Total: {{ $consultations->count() }} Konsultasi
        </span>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 rounded-r-xl mb-6 text-sm">{{ session('error') }}</div>
    @endif

    <div class="space-y-4">
        @forelse($consultations as $consultation)
            @php
                $isConflict = in_array($consultation->event_date->format('Y-m-d'), $bookedDates, true);
            @endphp
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-4 min-w-0">
                    <div class="w-11 h-11 rounded-2xl bg-[#FDF2EA] border border-[#F3DFD1] text-brown font-serif font-bold flex items-center justify-center shrink-0">
                        {{ strtoupper(mb_substr($consultation->user->name, 0, 2)) }}
                    </div>
                    <div class="space-y-1.5 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                {{ $consultation->status === 'accepted' ? 'bg-emerald-100 text-emerald-800' : ($consultation->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                {{ $consultation->status }}
                            </span>
                            <span class="text-xs text-muted">Acara: <strong class="text-darkbrown">{{ $consultation->event_date->format('d M Y') }}</strong></span>
                            @if($isConflict && $consultation->status === 'pending')
                                <span class="bg-rose-100 text-rose-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">
                                    ⚠ Bentrok Jadwal Terkonfirmasi
                                </span>
                            @endif
                        </div>
                        <h2 class="font-serif text-xl text-darkbrown leading-snug">{{ $consultation->user->name }} — {{ $consultation->package?->name ?? 'Konsultasi' }}</h2>
                        <p class="text-xs text-muted italic">"{{ Str::limit($consultation->initial_message, 140) }}"</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    @if($consultation->transaction)
                        <a href="{{ route('vendor.transactions.show', $consultation->transaction) }}" class="bg-[#FAF6F1] hover:bg-[#FBECE2] border border-brown/15 text-darkbrown text-xs font-semibold px-4 py-2.5 rounded-xl transition-colors">
                            Rincian &amp; Transaksi
                        </a>
                    @endif
                    <a href="{{ route('vendor.consultations.show', $consultation) }}" class="bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-colors">
                        Buka Detail &amp; Chat →
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl p-10 text-center border border-dashed border-brown/25">
                <p class="font-serif text-lg text-darkbrown mb-1">Belum Ada Konsultasi Masuk</p>
                <p class="text-sm text-muted">Pengajuan konsultasi dari calon pengantin akan muncul di halaman ini.</p>
            </div>
        @endforelse
    </div>
@endsection
