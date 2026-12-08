@extends('layouts.public')

@section('title', 'Katalog Paket - Sakura')

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-12">
    <div class="mb-8">
        <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-2">Khusus Pelanggan</p>
        <h1 class="font-serif text-3xl lg:text-4xl text-darkbrown">Katalog Paket Wedding Organizer</h1>
        <p class="text-sm text-muted mt-1">Menampilkan paket aktif dari vendor yang telah disetujui admin.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($packages as $package)
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 flex flex-col">
                @if($package->galleries->first())
                    <div class="h-48 overflow-hidden">
                        <img src="{{ Storage::url($package->galleries->first()->file_path) }}" alt="{{ $package->name }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="h-48 bg-cream flex items-center justify-center text-xs text-muted">
                        {{ $package->vendor->brand_name }}
                    </div>
                @endif
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex justify-between items-center text-[10px] font-semibold text-brown uppercase mb-1">
                        <span>{{ $package->vendor->brand_name }}</span>
                        <span>{{ $package->location }}</span>
                    </div>
                    <h2 class="font-serif text-xl text-darkbrown mb-2">{{ $package->name }}</h2>
                    <p class="text-xs text-muted mb-4 flex-1">{{ $package->description }}</p>
                    <div class="bg-cream rounded-xl p-3 text-xs space-y-1">
                        <div class="flex justify-between"><span class="text-muted">Kapasitas</span><span class="font-semibold">{{ $package->guest_capacity }} Tamu</span></div>
                        <div class="flex justify-between"><span class="text-muted">Durasi</span><span class="font-semibold">{{ $package->duration_hours }} Jam</span></div>
                        <div class="flex justify-between"><span class="text-muted">Harga Mulai</span><span class="font-bold text-darkbrown">Rp {{ number_format($package->base_price, 0, ',', '.') }}</span></div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-cream rounded-2xl p-10 text-center border border-dashed border-brown/20">
                <p class="text-muted text-sm">Belum ada paket tersedia saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
