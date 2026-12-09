@extends('layouts.vendor')

@section('title', 'Portofolio Vendor - Sakura Vendor')

@section('content')
    @include('vendor.partials.catalog-tabs')

    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-end gap-4">
        <div>
            <h1 class="font-serif text-2xl text-darkbrown">Album Portofolio Acara</h1>
            <p class="text-sm text-muted mt-1">Tampilkan hasil karya terbaik Anda berdasarkan acara, lokasi, dan konsep venue ({{ $albumCount }} / {{ $maxAlbums }} Album).</p>
        </div>
        @if($albumCount < $maxAlbums)
            <a href="{{ route('vendor.portfolios.create') }}" class="bg-brown hover:bg-darkbrown text-white text-sm font-medium py-2.5 px-5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                + Tambah Album Portofolio
            </a>
        @else
            <span class="bg-amber-100 text-amber-800 text-xs font-semibold py-2 px-4 rounded-xl">Kuota Maksimal ({{ $maxAlbums }} Album) Tercapai</span>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($portfolios as $portfolio)
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 flex flex-col justify-between">
                <div class="relative h-44 bg-cream overflow-hidden">
                    @if($portfolio->coverThumbnailUrl())
                        <img src="{{ $portfolio->coverThumbnailUrl() }}" alt="{{ $portfolio->title }}" loading="lazy" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-xs text-muted">Belum ada foto album</div>
                    @endif
                    <span class="absolute top-3 left-3 bg-white/90 text-darkbrown text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full">
                        {{ $portfolio->venue_type }}
                    </span>
                    <span class="absolute bottom-2 right-2 bg-darkbrown/85 text-white text-[10px] font-semibold px-2.5 py-0.5 rounded-full">
                        {{ $portfolio->images->count() }} Foto
                    </span>
                </div>

                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex justify-between items-start gap-2 mb-2">
                        <div>
                            <h3 class="font-serif text-lg text-darkbrown leading-snug">{{ $portfolio->title }}</h3>
                            <p class="text-[11px] text-muted mt-0.5">{{ $portfolio->city ?? '-' }} {{ $portfolio->event_date ? '• ' . $portfolio->event_date->format('d M Y') : '' }}</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $portfolio->status === 'visible' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700' }}">
                            {{ $portfolio->status }}
                        </span>
                    </div>

                    @if($portfolio->package)
                        <p class="text-[11px] text-brown font-medium mb-2">Terkait Paket: {{ $portfolio->package->name }}</p>
                    @endif

                    @if($portfolio->description)
                        <p class="text-xs text-muted line-clamp-2 mb-4">{{ $portfolio->description }}</p>
                    @endif

                    <div class="pt-3 border-t border-gray-100 flex gap-2 mt-auto">
                        <a href="{{ route('vendor.portfolios.edit', $portfolio) }}" class="flex-1 bg-white border border-gray-200 hover:border-brown text-darkbrown text-xs font-medium py-2 rounded-lg text-center">
                            Kelola Album &amp; Foto
                        </a>
                        <form action="{{ route('vendor.portfolios.destroy', $portfolio) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus album portofolio ini? Paket layanan terkait tidak ikut terhapus.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-white border border-red-200 hover:border-red-500 text-red-500 text-xs font-medium py-2 rounded-lg">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl p-10 text-center border border-dashed border-gray-300">
                <h3 class="text-lg font-semibold text-darkbrown mb-1">Belum Ada Album Portofolio</h3>
                <p class="text-sm text-muted mb-4">Unggah dokumentasi acara nyata untuk meyakinkan calon pengantin.</p>
                <a href="{{ route('vendor.portfolios.create') }}" class="inline-block bg-brown hover:bg-darkbrown text-white text-xs font-medium px-5 py-2.5 rounded-xl">Buat Album Pertama</a>
            </div>
        @endforelse
    </div>
@endsection
