@extends('layouts.vendor')

@section('title', 'Edit Paket - Sakura Vendor')

@section('content')
    <div class="max-w-5xl mx-auto w-full">
        @include('vendor.partials.catalog-tabs')

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('vendor.packages.index') }}" class="text-xs text-muted hover:text-brown">&larr; Kembali ke Daftar Paket</a>
                <h1 class="font-serif text-2xl text-darkbrown mt-2">Edit Paket: {{ $package->name }}</h1>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-cream text-darkbrown border border-brown/15">
                Galeri: {{ $package->images->count() }} / 12 Foto
            </span>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 lg:p-8 shadow-sm border border-gray-100">
            <form action="{{ route('vendor.packages.update', $package) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Nama Paket <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $package->name) }}" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kategori</label>
                        <select name="package_category_id" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('package_category_id', $package->package_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Tipe Venue <span class="text-red-500">*</span></label>
                        <select name="venue_type" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="indoor" {{ old('venue_type', $package->venue_type) === 'indoor' ? 'selected' : '' }}>Indoor</option>
                            <option value="outdoor" {{ old('venue_type', $package->venue_type) === 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                            <option value="hybrid" {{ old('venue_type', $package->venue_type) === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Deskripsi Paket <span class="text-red-500">*</span></label>
                        <textarea name="description" rows="3" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">{{ old('description', $package->description) }}</textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Belum Termasuk / Exclude (Opsional, 1 item per baris)</label>
                        <textarea name="excluded_items" rows="2" placeholder="Contoh:&#10;Sewa gedung / venue acara&#10;Biaya KUA &amp; akomodasi luar kota" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">{{ old('excluded_items', $package->excluded_items) }}</textarea>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Harga Mulai Dari (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="base_price" value="{{ old('base_price', $package->base_price) }}" required min="0" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kota / Lokasi <span class="text-red-500">*</span></label>
                        <input type="text" name="location" value="{{ old('location', $package->location) }}" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kapasitas Tamu <span class="text-red-500">*</span></label>
                        <input type="number" name="guest_capacity" value="{{ old('guest_capacity', $package->guest_capacity) }}" required min="1" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                        <p class="text-[11px] text-muted mt-1">Jumlah tamu maksimum yang bisa dilayani paket ini.</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kapasitas Minimum (Tamu)</label>
                        <input type="number" name="capacity_min" value="{{ old('capacity_min', $package->capacity_min) }}" min="1" placeholder="Otomatis 60% dari kapasitas" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kapasitas Maksimum (Tamu)</label>
                        <input type="number" name="capacity_max" value="{{ old('capacity_max', $package->capacity_max) }}" min="1" placeholder="Default: kapasitas tamu" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Durasi Layanan (Jam) <span class="text-red-500">*</span></label>
                        <input type="number" name="duration_hours" value="{{ old('duration_hours', $package->duration_hours) }}" required min="1" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Status <span class="text-red-500">*</span></label>
                        <select name="status" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="active" {{ old('status', $package->status) === 'active' ? 'selected' : '' }}>Active (Wajib ada foto cover)</option>
                            <option value="draft" {{ old('status', $package->status) === 'draft' ? 'selected' : '' }}>Draft (Disembunyikan)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-2">Fasilitas Utama</label>
                    <div class="flex flex-wrap gap-4 text-sm">
                        <label class="flex items-center gap-2"><input type="checkbox" name="has_catering" value="1" {{ old('has_catering', $package->has_catering) ? 'checked' : '' }}> Katering</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="has_decoration" value="1" {{ old('has_decoration', $package->has_decoration) ? 'checked' : '' }}> Dekorasi</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="has_documentation" value="1" {{ old('has_documentation', $package->has_documentation) ? 'checked' : '' }}> Dokumentasi</label>
                    </div>
                </div>

                <!-- Rincian Biaya Acuan: kategori pos dipakai kalkulator untuk skor fokus -->
                <div class="pt-4 border-t border-gray-100">
                    <label class="text-xs font-semibold text-darkbrown block mb-2">Rincian Biaya Acuan (Opsional)</label>
                    <p class="text-[11px] text-muted mb-2">Kategori biaya dipakai kalkulator untuk mencocokkan fokus dana pelanggan (Venue, Katering, Dekorasi, Dokumentasi).</p>
                    <div class="space-y-2">
                        @php $breakdownRows = $package->costBreakdowns->count(); @endphp
                        @foreach($package->costBreakdowns as $i => $item)
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-2">
                                <input type="text" name="cost_breakdowns[{{ $i }}][item_name]" value="{{ old("cost_breakdowns.{$i}.item_name", $item->item_name) }}" placeholder="Item biaya" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                <select name="cost_breakdowns[{{ $i }}][pos_key]" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                    @foreach(\App\Enums\CostPos::options() as $posValue => $posLabel)
                                        <option value="{{ $posValue }}" {{ old("cost_breakdowns.{$i}.pos_key", $item->pos_key ?? 'lainnya') === $posValue ? 'selected' : '' }}>{{ $posLabel }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="cost_breakdowns[{{ $i }}][estimated_price]" value="{{ old("cost_breakdowns.{$i}.estimated_price", $item->estimated_price) }}" placeholder="Estimasi harga (Rp)" min="0" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                <input type="text" name="cost_breakdowns[{{ $i }}][description]" value="{{ old("cost_breakdowns.{$i}.description", $item->description) }}" placeholder="Catatan item" class="bg-cream rounded-lg px-3 py-2 text-xs">
                            </div>
                        @endforeach
                        @for($i = $breakdownRows; $i < $breakdownRows + 2; $i++)
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-2">
                                <input type="text" name="cost_breakdowns[{{ $i }}][item_name]" value="{{ old("cost_breakdowns.{$i}.item_name") }}" placeholder="Item biaya baru" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                <select name="cost_breakdowns[{{ $i }}][pos_key]" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                    <option value="lainnya">Kategori: Lainnya</option>
                                    @foreach(\App\Enums\CostPos::options() as $posValue => $posLabel)
                                        <option value="{{ $posValue }}" {{ old("cost_breakdowns.{$i}.pos_key") === $posValue ? 'selected' : '' }}>{{ $posLabel }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="cost_breakdowns[{{ $i }}][estimated_price]" value="{{ old("cost_breakdowns.{$i}.estimated_price") }}" placeholder="Estimasi harga (Rp)" min="0" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                <input type="text" name="cost_breakdowns[{{ $i }}][description]" value="{{ old("cost_breakdowns.{$i}.description") }}" placeholder="Catatan item" class="bg-cream rounded-lg px-3 py-2 text-xs">
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Manajemen Galeri Foto Paket -->
                <div class="pt-6 border-t border-gray-100 space-y-5">
                    <div>
                        <h2 class="font-serif text-xl text-darkbrown">Galeri Foto Paket ({{ $package->images->count() }} / 12)</h2>
                        <p class="text-xs text-muted mt-1">Atur urutan foto, edit keterangan, pilih foto cover, atau unggah foto tambahan (JPG/PNG/WEBP, maks. 5 MB/file).</p>
                    </div>

                    @if($package->images->isNotEmpty())
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($package->images as $img)
                                <div class="rounded-2xl border {{ $img->is_cover ? 'border-[#f4a6b7] ring-2 ring-[#f4a6b7]/40 bg-cream/40' : 'border-gray-200 bg-white' }} overflow-hidden flex flex-col">
                                    <div class="relative h-40 bg-cream">
                                        <img src="{{ $img->thumbnailUrl() }}" alt="{{ $img->caption ?? $package->name }}" loading="lazy" class="w-full h-full object-cover">
                                        @if($img->is_cover)
                                            <span class="absolute top-2 left-2 bg-darkbrown text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">Cover Utama</span>
                                        @endif
                                    </div>
                                    <div class="p-3 space-y-2.5 flex-1 flex flex-col">
                                        <div class="grid grid-cols-3 gap-2 items-center">
                                            <label class="text-[11px] font-semibold text-darkbrown">Urutan</label>
                                            <input type="number"
                                                   name="existing_images[{{ $img->id }}][sort_order]"
                                                   value="{{ old("existing_images.{$img->id}.sort_order", $img->sort_order) }}"
                                                   min="0"
                                                   class="col-span-2 bg-cream rounded-lg px-2.5 py-1 text-xs border border-gray-200">
                                        </div>
                                        <div>
                                            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Keterangan Foto</label>
                                            <input type="text"
                                                   name="existing_images[{{ $img->id }}][caption]"
                                                   value="{{ old("existing_images.{$img->id}.caption", $img->caption) }}"
                                                   placeholder="Contoh: Pelaminan utama malam hari"
                                                   class="w-full bg-cream rounded-lg px-2.5 py-1.5 text-xs border border-gray-200">
                                        </div>
                                        <div class="pt-2 mt-auto flex items-center gap-2 border-t border-gray-100">
                                            @if(!$img->is_cover)
                                                <button type="submit"
                                                        form="pkg-set-cover-{{ $img->id }}"
                                                        class="flex-1 bg-cream hover:bg-peach text-darkbrown text-[11px] font-semibold py-1.5 px-2 rounded-lg transition-colors">
                                                    Jadikan Cover
                                                </button>
                                            @else
                                                <span class="flex-1 text-center text-[11px] font-semibold text-emerald-700 py-1.5">Aktif Sebagai Cover</span>
                                            @endif
                                            <button type="submit"
                                                    form="pkg-del-img-{{ $img->id }}"
                                                    onclick="return confirm('Hapus foto ini dari galeri?');"
                                                    class="bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-semibold py-1.5 px-3 rounded-lg transition-colors">
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-2xl border border-dashed border-amber-300 bg-amber-50 p-5 text-xs text-amber-800">
                            Paket ini belum memiliki foto. Unggah foto cover agar paket dapat diaktifkan di katalog pelanggan.
                        </div>
                    @endif

                    @if($package->images->count() < 12)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-cream/60 rounded-2xl p-4 border border-brown/10">
                            <div>
                                <label class="text-xs font-semibold text-darkbrown block mb-1">Unggah Cover Baru (Opsional)</label>
                                <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp" class="w-full text-xs">
                                <input type="text" name="cover_caption" placeholder="Keterangan cover baru (opsional)" class="mt-2 w-full bg-white rounded-lg px-3 py-1.5 text-xs border border-gray-200">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-darkbrown block mb-1">Tambah Foto Galeri Sekaligus (Sisa kuota: {{ 12 - $package->images->count() }})</label>
                                <input type="file" name="gallery_images[]" id="pkg-edit-gallery-input" accept="image/jpeg,image/png,image/webp" multiple class="w-full text-xs">
                                <div id="pkg-edit-gallery-preview" class="mt-2 grid grid-cols-4 gap-2"></div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('vendor.packages.index') }}" class="px-6 py-3 rounded-xl border border-gray-200 text-sm text-darkbrown hover:bg-gray-50">Kembali</a>
                    <button type="submit" class="bg-brown hover:bg-darkbrown text-white font-medium py-3 px-8 rounded-xl text-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <!-- Form terpisah untuk aksi per-foto agar tidak nested form -->
        @foreach($package->images as $img)
            @if(!$img->is_cover)
                <form id="pkg-set-cover-{{ $img->id }}" action="{{ route('vendor.packages.images.cover', [$package, $img]) }}" method="POST" class="hidden">
                    @csrf
                    @method('PATCH')
                </form>
            @endif
            <form id="pkg-del-img-{{ $img->id }}" action="{{ route('vendor.packages.images.destroy', [$package, $img]) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('pkg-edit-gallery-input');
        var preview = document.getElementById('pkg-edit-gallery-preview');
        if (input && preview) {
            input.addEventListener('change', function () {
                preview.innerHTML = '';
                Array.from(input.files || []).forEach(function (file) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'h-14 w-full object-cover rounded-lg border border-brown/20';
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            });
        }
    });
    </script>
@endsection
