@extends('layouts.vendor')

@section('title', 'Kelola Paket - Sakura Vendor')

@section('content')
    @include('vendor.partials.catalog-tabs')

    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-end gap-4">
        <div>
            <h1 class="font-serif text-3xl text-darkbrown">Daftar Paket Layanan</h1>
            <p class="text-sm text-muted mt-1">Kelola paket pernikahan, galeri foto, dan rincian biaya acuan yang tampil di katalog pelanggan.</p>
        </div>
        <a href="{{ route('vendor.packages.create') }}" class="bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs sm:text-sm font-semibold py-2.5 px-5 rounded-xl transition-colors shadow-xs flex items-center justify-center gap-2 shrink-0">
            + Tambah Paket
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($packages as $package)
        <article class="bg-white rounded-3xl overflow-hidden border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] hover:shadow-[0_14px_35px_-10px_rgba(74,53,37,0.12)] transition-all flex flex-col justify-between">
            <div>
                <div class="relative h-48 bg-cream overflow-hidden">
                    @if($package->coverThumbnailUrl())
                        <img src="{{ $package->coverThumbnailUrl() }}" alt="{{ $package->name }}" loading="lazy" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-peach/30 flex items-center justify-center text-xs text-muted">Belum ada foto cover</div>
                    @endif
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase shadow-2xs
                        {{ $package->is_taken_down ? 'bg-rose-600 text-white' : ($package->status === 'active' ? 'bg-emerald-600 text-white' : 'bg-white/95 text-slate-700') }}">
                        {{ $package->is_taken_down ? 'takedown' : $package->status }}
                    </span>
                    <span class="absolute bottom-3 right-3 bg-darkbrown/80 backdrop-blur-xs text-white text-[10px] font-medium px-2.5 py-1 rounded-full">
                        {{ $package->images->count() }} / 12 Foto
                    </span>
                </div>

                <div class="p-5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-brown mb-1">
                        {{ $package->location }} • {{ ucfirst($package->venue_type) }}
                    </p>
                    <h3 class="font-serif text-xl text-darkbrown leading-snug mb-2">{{ $package->name }}</h3>
                    <p class="text-xs text-muted line-clamp-2 mb-4">{{ $package->description }}</p>

                    <div class="bg-[#FDF2EA] rounded-2xl p-3.5 border border-[#F3DFD1] space-y-1.5 text-xs mb-4">
                        <div class="flex justify-between">
                            <span class="text-muted">Kapasitas</span>
                            <strong class="text-darkbrown">{{ $package->guest_capacity }} Tamu • {{ $package->duration_hours }} Jam</strong>
                        </div>
                        <div class="flex justify-between items-baseline">
                            <span class="text-muted">Mulai Dari</span>
                            <strong class="text-sm font-bold text-darkbrown">Rp {{ number_format($package->base_price, 0, ',', '.') }}</strong>
                        </div>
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
                </div>
            </div>

            <div class="px-5 pb-5 pt-3 border-t border-brown/10 flex gap-2.5">
                <a href="{{ route('vendor.packages.edit', $package) }}" class="flex-1 bg-[#FAF6F1] hover:bg-[#FBECE2] border border-brown/15 text-darkbrown text-xs font-semibold py-2.5 rounded-xl text-center transition-colors">
                    Edit &amp; Galeri
                </a>
                <form action="{{ route('vendor.packages.destroy', $package) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus paket ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 text-xs font-semibold py-2.5 rounded-xl transition-colors">
                        Hapus
                    </button>
                </form>
            </div>
        </article>
        @empty
        <div class="col-span-full bg-white rounded-3xl p-10 text-center border border-dashed border-brown/25">
            <h3 class="font-serif text-xl text-darkbrown mb-1">Belum Ada Paket</h3>
            <p class="text-sm text-muted mb-4">Klik "+ Tambah Paket" untuk membuat paket layanan pertama Anda.</p>
            <a href="{{ route('vendor.packages.create') }}" class="inline-block bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs font-semibold px-5 py-2.5 rounded-xl">+ Tambah Paket</a>
        </div>
        @endforelse
    </div>
@endsection
