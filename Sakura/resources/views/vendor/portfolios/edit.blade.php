@extends('layouts.vendor')

@section('title', 'Kelola Album Portofolio - Sakura Vendor')

@section('content')
    <div class="max-w-5xl mx-auto w-full">
        @include('vendor.partials.catalog-tabs')

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('vendor.portfolios.index') }}" class="text-xs text-muted hover:text-brown">&larr; Kembali ke Portofolio</a>
                <h1 class="font-serif text-2xl text-darkbrown mt-2">Album: {{ $portfolio->title }}</h1>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-cream text-darkbrown border border-brown/15">
                Foto Album: {{ $portfolio->images->count() }} / {{ $maxImages }}
            </span>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">
                <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 lg:p-8 shadow-sm border border-gray-100">
            <form action="{{ route('vendor.portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Judul Album Acara <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $portfolio->title) }}" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kota Pelaksanaan <span class="text-red-500">*</span></label>
                        <input type="text" name="city" value="{{ old('city', $portfolio->city) }}" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Tanggal Acara</label>
                        <input type="date" name="event_date" value="{{ old('event_date', $portfolio->event_date?->format('Y-m-d')) }}" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Tipe Tempat <span class="text-red-500">*</span></label>
                        <select name="venue_type" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="indoor" {{ old('venue_type', $portfolio->venue_type) === 'indoor' ? 'selected' : '' }}>Indoor</option>
                            <option value="outdoor" {{ old('venue_type', $portfolio->venue_type) === 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                            <option value="both" {{ old('venue_type', $portfolio->venue_type) === 'both' ? 'selected' : '' }}>Both (Indoor &amp; Outdoor)</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Hubungkan ke Paket (Opsional)</label>
                        <select name="package_id" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="">-- Tidak terhubung ke paket tertentu --</option>
                            @foreach($packages as $pkg)
                                <option value="{{ $pkg->id }}" {{ old('package_id', $portfolio->package_id) == $pkg->id ? 'selected' : '' }}>{{ $pkg->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Visibilitas Album <span class="text-red-500">*</span></label>
                        <select name="status" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="visible" {{ old('status', $portfolio->status) === 'visible' ? 'selected' : '' }}>Visible (Tampil di Profil Vendor)</option>
                            <option value="hidden" {{ old('status', $portfolio->status) === 'hidden' ? 'selected' : '' }}>Hidden (Disembunyikan)</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Deskripsi Acara</label>
                        <textarea name="description" rows="3" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">{{ old('description', $portfolio->description) }}</textarea>
                    </div>
                </div>

                <!-- Daftar Foto dalam Album -->
                <div class="pt-6 border-t border-gray-100 space-y-5">
                    <div>
                        <h2 class="font-serif text-xl text-darkbrown">Foto Dokumentasi Album ({{ $portfolio->images->count() }} / {{ $maxImages }})</h2>
                        <p class="text-xs text-muted mt-1">Atur urutan tampilan, caption, atau tentukan foto cover album.</p>
                    </div>

                    @if($portfolio->images->isNotEmpty())
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($portfolio->images as $img)
                                <div class="rounded-2xl border {{ $img->is_cover ? 'border-[#f4a6b7] ring-2 ring-[#f4a6b7]/40 bg-cream/40' : 'border-gray-200 bg-white' }} overflow-hidden flex flex-col">
                                    <div class="relative h-40 bg-cream">
                                        <img src="{{ $img->thumbnailUrl() }}" alt="{{ $img->caption ?? $portfolio->title }}" loading="lazy" class="w-full h-full object-cover">
                                        @if($img->is_cover)
                                            <span class="absolute top-2 left-2 bg-darkbrown text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">Cover Album</span>
                                        @endif
                                    </div>
                                    <div class="p-3 space-y-2.5 flex-1 flex flex-col">
                                        <div class="grid grid-cols-3 gap-2 items-center">
                                            <label class="text-[11px] font-semibold text-darkbrown">Urutan</label>
                                            <input type="number"
                                                   name="existing_images[{{ $img->id }}][order_index]"
                                                   value="{{ old("existing_images.{$img->id}.order_index", $img->order_index) }}"
                                                   min="0"
                                                   class="col-span-2 bg-cream rounded-lg px-2.5 py-1 text-xs border border-gray-200">
                                        </div>
                                        <div>
                                            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Keterangan Foto</label>
                                            <input type="text"
                                                   name="existing_images[{{ $img->id }}][caption]"
                                                   value="{{ old("existing_images.{$img->id}.caption", $img->caption) }}"
                                                   placeholder="Contoh: Prosesi sungkeman"
                                                   class="w-full bg-cream rounded-lg px-2.5 py-1.5 text-xs border border-gray-200">
                                        </div>
                                        <div class="pt-2 mt-auto flex items-center gap-2 border-t border-gray-100">
                                            @if(!$img->is_cover)
                                                <button type="submit"
                                                        form="port-set-cover-{{ $img->id }}"
                                                        class="flex-1 bg-cream hover:bg-peach text-darkbrown text-[11px] font-semibold py-1.5 px-2 rounded-lg transition-colors">
                                                    Jadikan Cover
                                                </button>
                                            @else
                                                <span class="flex-1 text-center text-[11px] font-semibold text-emerald-700 py-1.5">Aktif Sebagai Cover</span>
                                            @endif
                                            <button type="submit"
                                                    form="port-del-img-{{ $img->id }}"
                                                    onclick="return confirm('Hapus foto ini dari album?');"
                                                    class="bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-semibold py-1.5 px-3 rounded-lg transition-colors">
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($portfolio->images->count() < $maxImages)
                        <div class="bg-cream/60 rounded-2xl p-4 border border-brown/10">
                            <label class="text-xs font-semibold text-darkbrown block mb-1">Tambah Foto Baru ke Album (Sisa kuota: {{ $maxImages - $portfolio->images->count() }})</label>
                            <input type="file" name="images[]" id="portfolio-edit-images" accept="image/jpeg,image/png,image/webp" multiple class="w-full text-xs">
                            <div id="portfolio-edit-preview" class="mt-3 grid grid-cols-3 sm:grid-cols-6 gap-2"></div>
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('vendor.portfolios.index') }}" class="px-6 py-3 rounded-xl border border-gray-200 text-sm text-darkbrown">Kembali</a>
                    <button type="submit" class="bg-brown hover:bg-darkbrown text-white font-medium py-3 px-8 rounded-xl text-sm">Simpan Album &amp; Foto</button>
                </div>
            </form>
        </div>

        @foreach($portfolio->images as $img)
            @if(!$img->is_cover)
                <form id="port-set-cover-{{ $img->id }}" action="{{ route('vendor.portfolios.images.cover', [$portfolio, $img]) }}" method="POST" class="hidden">
                    @csrf
                    @method('PATCH')
                </form>
            @endif
            <form id="port-del-img-{{ $img->id }}" action="{{ route('vendor.portfolios.images.destroy', [$portfolio, $img]) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('portfolio-edit-images');
        var preview = document.getElementById('portfolio-edit-preview');
        if (input && preview) {
            input.addEventListener('change', function () {
                preview.innerHTML = '';
                Array.from(input.files || []).forEach(function (file) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'h-16 w-full object-cover rounded-lg border border-brown/20';
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            });
        }
    });
    </script>
@endsection
