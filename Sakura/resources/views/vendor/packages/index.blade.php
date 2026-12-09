@extends('layouts.vendor')

@section('title', 'Kelola Paket - Sakura Vendor')

@section('content')
    @include('vendor.partials.catalog-tabs')

    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-end gap-4">
        <div>
            <h1 class="font-serif text-2xl text-darkbrown">Daftar Paket Layanan</h1>
            <p class="text-sm text-muted mt-1">Kelola paket pernikahan (status draft, active, atau takedown).</p>
        </div>
        <a href="{{ route('vendor.packages.create') }}" class="bg-brown hover:bg-darkbrown text-white text-sm font-medium py-2.5 px-5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
            + Tambah Paket
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($packages as $package)
        <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 flex flex-col justify-between">
            @if($package->coverThumbnailUrl())
                <div class="relative h-44 w-full overflow-hidden">
                    <img src="{{ $package->coverThumbnailUrl() }}" alt="{{ $package->name }}" loading="lazy" class="w-full h-full object-cover">
                    <span class="absolute bottom-2 right-2 bg-darkbrown/80 text-white text-[10px] font-medium px-2 py-0.5 rounded-full">
                        {{ $package->images->count() }} Foto
                    </span>
                </div>
            @else
                <div class="h-44 w-full bg-cream flex items-center justify-center text-xs text-muted">Tidak ada foto cover</div>
            @endif

            <div class="p-5 flex-1 flex flex-col">
                <div class="flex justify-between items-start gap-2 mb-2">
                    <div>
                        <h3 class="font-serif text-lg text-darkbrown">{{ $package->name }}</h3>
                        <p class="text-[10px] text-muted uppercase">{{ $package->location }} • {{ $package->venue_type }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                        {{ $package->is_taken_down ? 'bg-red-100 text-red-700' : ($package->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700') }}">
                        {{ $package->is_taken_down ? 'takedown' : $package->status }}
                    </span>
                </div>

                <p class="text-xs text-muted line-clamp-2 mb-4">{{ $package->description }}</p>

                <div class="text-xs text-gray-600 space-y-1 mb-4">
                    <div>Kapasitas: <strong>{{ $package->guest_capacity }} Tamu</strong> • {{ $package->duration_hours }} Jam</div>
                    <div>Mulai Dari: <strong>Rp {{ number_format($package->base_price, 0, ',', '.') }}</strong></div>
                </div>

                @if($package->takedowns()->whereIn('action_type', ['warning', 'takedown'])->exists())
                    @php $latestMod = $package->takedowns()->whereIn('action_type', ['warning', 'takedown'])->first(); @endphp
                    <div class="mb-3 bg-amber-50 border border-amber-200 rounded-xl p-3 text-[11px] space-y-1.5">
                        <strong class="text-amber-900 uppercase block">{{ $latestMod->action_type }}: {{ $latestMod->reason }}</strong>
                        <form method="POST" action="{{ route('vendor.packages.appeal', $package) }}" class="flex gap-1">
                            @csrf
                            <input type="text" name="vendor_appeal" required placeholder="Ajukan banding..." class="flex-1 bg-white rounded-lg px-2 py-1 border border-amber-200">
                            <button type="submit" class="bg-brown text-white px-2.5 py-1 rounded-lg font-semibold">Banding</button>
                        </form>
                    </div>
                @endif

                <div class="pt-3 border-t border-gray-100 flex gap-2 mt-auto">
                    <a href="{{ route('vendor.packages.edit', $package) }}" class="flex-1 bg-white border border-gray-200 hover:border-brown text-darkbrown text-xs font-medium py-2 rounded-lg text-center">Edit</a>
                    <form action="{{ route('vendor.packages.destroy', $package) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus paket ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-white border border-red-200 hover:border-red-500 text-red-500 text-xs font-medium py-2 rounded-lg">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-2xl p-8 text-center border border-dashed border-gray-300">
            <h3 class="text-lg font-semibold text-darkbrown mb-1">Belum Ada Paket</h3>
            <p class="text-sm text-muted">Klik "+ Tambah Paket" untuk membuat paket layanan pertama Anda.</p>
        </div>
        @endforelse
    </div>
@endsection
