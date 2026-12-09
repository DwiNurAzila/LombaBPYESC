@extends('layouts.public')

@section('title', 'Galeri Inspirasi Pernikahan - Sakura')

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10 space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-1">Kurasi Tema</p>
            <h1 class="font-serif text-3xl text-darkbrown">Galeri Inspirasi Pernikahan</h1>
            <p class="text-sm text-muted mt-1">Temukan referensi konsep dekorasi dan busana untuk hari bahagia Anda.</p>
        </div>
        <form method="GET" action="{{ route('pelanggan.inspirasi.index') }}" class="flex gap-2">
            <select name="theme" class="bg-cream rounded-xl px-4 py-2 text-xs border border-peach">
                <option value="">Semua Tema</option>
                @foreach($themes as $theme)
                    <option value="{{ $theme }}" {{ request('theme') === $theme ? 'selected' : '' }}>{{ $theme }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-brown text-white text-xs font-semibold px-4 py-2 rounded-xl">Filter</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($inspirations as $item)
            <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm flex flex-col">
                <div class="h-48 bg-cream">
                    @if($item->coverUrl())
                        <img src="{{ $item->coverUrl() }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-peach/40 font-serif text-lg text-darkbrown px-4 text-center">{{ $item->theme }}</div>
                    @endif
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <span class="text-[10px] font-bold uppercase text-brown mb-1">{{ $item->theme }}</span>
                    <h2 class="font-serif text-xl text-darkbrown mb-2">{{ $item->title }}</h2>
                    <p class="text-xs text-muted line-clamp-3 mb-4 flex-1">{{ $item->content }}</p>
                    <a href="{{ route('pelanggan.inspirasi.show', $item) }}" class="text-xs font-semibold text-brown hover:underline">Baca Detail Inspirasi →</a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-cream rounded-2xl p-10 text-center text-sm text-muted">Belum ada konten inspirasi dipublikasikan.</div>
        @endforelse
    </div>
</div>
@endsection
