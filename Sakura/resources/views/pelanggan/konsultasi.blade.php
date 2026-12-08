@extends('layouts.public')

@section('title', 'Konsultasi - Sakura')

@section('content')
<div class="max-w-4xl mx-auto px-4 lg:px-8 py-12">
    <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-2">Khusus Pelanggan</p>
    <h1 class="font-serif text-3xl text-darkbrown mb-2">Ajukan Konsultasi</h1>
    <p class="text-sm text-muted mb-8">Halaman ini hanya dapat diakses oleh Pelanggan yang sudah masuk.</p>

    <div class="bg-cream rounded-3xl p-8 border border-peach">
        <p class="text-sm text-darkbrown">Halo, <strong>{{ Auth::user()->name }}</strong>. Anda dapat memilih vendor terverifikasi dari <a href="{{ route('pelanggan.katalog') }}" class="text-brown underline font-medium">Katalog Paket</a> untuk memulai sesi konsultasi.</p>
    </div>
</div>
@endsection
