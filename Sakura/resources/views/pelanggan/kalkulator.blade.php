@extends('layouts.public')

@section('title', 'Kalkulator Anggaran - Sakura')

@section('content')
<div class="max-w-5xl mx-auto px-4 lg:px-8 py-12">
    <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-2">Khusus Pelanggan</p>
    <h1 class="font-serif text-3xl text-darkbrown mb-2">Kalkulator Anggaran Pernikahan</h1>
    <p class="text-sm text-muted mb-8">Rencanakan distribusi anggaran pernikahan Anda berdasarkan prioritas pos pengeluaran.</p>

    <div class="bg-cream rounded-3xl p-8 border border-peach">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
            <div class="bg-white rounded-2xl p-5 border border-gray-100">
                <p class="text-xs text-muted uppercase font-semibold mb-1">Gedung & Katering (42%)</p>
                <p class="text-xl font-bold text-darkbrown">Rp 50.400.000</p>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-gray-100">
                <p class="text-xs text-muted uppercase font-semibold mb-1">Dekorasi & Lighting (23%)</p>
                <p class="text-xl font-bold text-darkbrown">Rp 27.600.000</p>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-gray-100">
                <p class="text-xs text-muted uppercase font-semibold mb-1">Dokumentasi (13%)</p>
                <p class="text-xl font-bold text-darkbrown">Rp 15.600.000</p>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-gray-100">
                <p class="text-xs text-muted uppercase font-semibold mb-1">Jasa WO & Busana (22%)</p>
                <p class="text-xl font-bold text-darkbrown">Rp 26.400.000</p>
            </div>
        </div>
    </div>
</div>
@endsection
