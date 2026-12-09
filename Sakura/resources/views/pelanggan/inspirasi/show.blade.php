@extends('layouts.public')

@section('title', $inspiration->title . ' - Sakura')

@section('content')
<div class="max-w-4xl mx-auto px-4 lg:px-8 py-10 space-y-6">
    <a href="{{ route('pelanggan.inspirasi.index') }}" class="text-xs text-brown hover:underline">&larr; Kembali ke Galeri Inspirasi</a>

    <article class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm">
        @if($inspiration->coverUrl())
            <img src="{{ $inspiration->coverUrl() }}" alt="{{ $inspiration->title }}" class="w-full h-80 object-cover">
        @endif
        <div class="p-6 lg:p-8 space-y-4">
            <span class="inline-block bg-peach text-darkbrown text-xs font-semibold px-3 py-1 rounded-full uppercase">{{ $inspiration->theme }}</span>
            <h1 class="font-serif text-3xl text-darkbrown">{{ $inspiration->title }}</h1>
            <div class="text-sm text-darkbrown leading-relaxed whitespace-pre-line">{{ $inspiration->content }}</div>

            @if($inspiration->images->count() > 1)
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 pt-4">
                    @foreach($inspiration->images as $img)
                        <img src="{{ Storage::url($img->image_path) }}" alt="Foto inspirasi" class="h-36 w-full object-cover rounded-xl">
                    @endforeach
                </div>
            @endif
        </div>
    </article>
</div>
@endsection
