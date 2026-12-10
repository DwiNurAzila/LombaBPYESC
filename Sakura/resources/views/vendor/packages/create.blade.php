@extends('layouts.vendor')

@section('title', 'Tambah Paket - Sakura Vendor')

@section('content')
    <div class="max-w-4xl mx-auto w-full">
        <div class="mb-6">
            <a href="{{ route('vendor.packages.index') }}" class="text-xs text-muted hover:text-brown">&larr; Kembali ke Daftar Paket</a>
            <h1 class="font-serif text-2xl text-darkbrown mt-2">Tambah Paket Baru</h1>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">
                <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 lg:p-8 shadow-sm border border-gray-100">
            <form action="{{ route('vendor.packages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Nama Paket <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Paket Silver Akad + Resepsi" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kategori</label>
                        <select name="package_category_id" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('package_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Tipe Venue <span class="text-red-500">*</span></label>
                        <select name="venue_type" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="indoor" {{ old('venue_type') === 'indoor' ? 'selected' : '' }}>Indoor</option>
                            <option value="outdoor" {{ old('venue_type') === 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                            <option value="hybrid" {{ old('venue_type') === 'hybrid' ? 'selected' : '' }}>Hybrid (Indoor & Outdoor)</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Deskripsi Paket <span class="text-red-500">*</span></label>
                        <textarea name="description" rows="3" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">{{ old('description') }}</textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Belum Termasuk / Exclude (Opsional, 1 item per baris)</label>
                        <textarea name="excluded_items" rows="2" placeholder="Contoh:&#10;Sewa gedung / venue acara&#10;Biaya KUA &amp; akomodasi luar kota" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">{{ old('excluded_items') }}</textarea>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Harga Mulai Dari (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="base_price" value="{{ old('base_price') }}" required min="0" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kota / Lokasi <span class="text-red-500">*</span></label>
                        <input type="text" name="location" value="{{ old('location') }}" required placeholder="Contoh: Yogyakarta" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kapasitas Tamu <span class="text-red-500">*</span></label>
                        <input type="number" name="guest_capacity" value="{{ old('guest_capacity') }}" required min="1" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                        <p class="text-[11px] text-muted mt-1">Jumlah tamu maksimum yang bisa dilayani paket ini.</p>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kapasitas Minimum (Tamu)</label>
                        <input type="number" name="capacity_min" value="{{ old('capacity_min') }}" min="1" placeholder="Otomatis 60% dari kapasitas" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kapasitas Maksimum (Tamu)</label>
                        <input type="number" name="capacity_max" value="{{ old('capacity_max') }}" min="1" placeholder="Default: kapasitas tamu" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Durasi Layanan (Jam) <span class="text-red-500">*</span></label>
                        <input type="number" name="duration_hours" value="{{ old('duration_hours') }}" required min="1" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Status Publikasi <span class="text-red-500">*</span></label>
                        <select name="status" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Tampil di Katalog)</option>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Disembunyikan)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-2">Fasilitas Utama</label>
                    <div class="flex flex-wrap gap-4 text-sm">
                        <label class="flex items-center gap-2"><input type="checkbox" name="has_catering" value="1" {{ old('has_catering') ? 'checked' : '' }}> Katering</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="has_decoration" value="1" {{ old('has_decoration') ? 'checked' : '' }}> Dekorasi</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="has_documentation" value="1" {{ old('has_documentation') ? 'checked' : '' }}> Dokumentasi</label>
                    </div>
                </div>

                <!-- Fasilitas Detail, Rincian Biaya Acuan, Timeline -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-gray-100">
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-2">Detail Fasilitas (Opsional)</label>
                        <div class="space-y-2">
                            @for($i = 0; $i < 2; $i++)
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="facilities[{{ $i }}][name]" placeholder="Nama fasilitas" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                    <input type="text" name="facilities[{{ $i }}][detail]" placeholder="Keterangan" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-2">Timeline Acara (Opsional)</label>
                        <div class="space-y-2">
                            @for($i = 0; $i < 2; $i++)
                                <div class="grid grid-cols-3 gap-2">
                                    <input type="text" name="timelines[{{ $i }}][phase_title]" placeholder="Fase (H-30)" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                    <input type="text" name="timelines[{{ $i }}][activity]" placeholder="Aktivitas" class="col-span-2 bg-cream rounded-lg px-3 py-2 text-xs">
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100">
                    <label class="text-xs font-semibold text-darkbrown block mb-2">Rincian Biaya Acuan (Opsional)</label>
                    <div class="space-y-2">
                        @for($i = 0; $i < 2; $i++)
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-2">
                                <input type="text" name="cost_breakdowns[{{ $i }}][item_name]" placeholder="Item biaya (misal: Dekorasi Pelaminan)" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                <select name="cost_breakdowns[{{ $i }}][pos_key]" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                    <option value="lainnya">Kategori: Lainnya</option>
                                    @foreach(\App\Enums\CostPos::options() as $posValue => $posLabel)
                                        <option value="{{ $posValue }}">{{ $posLabel }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="cost_breakdowns[{{ $i }}][estimated_price]" placeholder="Estimasi harga (Rp)" min="0" class="bg-cream rounded-lg px-3 py-2 text-xs">
                                <input type="text" name="cost_breakdowns[{{ $i }}][description]" placeholder="Catatan item" class="bg-cream rounded-lg px-3 py-2 text-xs">
                            </div>
                        @endfor
                    </div>
                    <p class="text-[11px] text-muted mt-2">Kategori biaya dipakai kalkulator untuk mencocokkan fokus dana pelanggan (Venue, Katering, Dekorasi, Dokumentasi).</p>
                </div>

                <div class="pt-4 border-t border-gray-100 space-y-4">
                    <div>
                        <h3 class="text-sm font-semibold text-darkbrown">Galeri Foto Paket</h3>
                        <p class="text-xs text-muted mt-0.5">Format JPG, PNG, atau WEBP (maks. 5 MB/file, total maksimal 12 foto). Paket berstatus Active wajib memiliki 1 foto cover.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-cream/60 rounded-2xl p-4 border border-brown/10">
                            <label class="text-xs font-semibold text-darkbrown block mb-1">Foto Utama / Cover</label>
                            <input type="file" name="cover_image" id="pkg-cover-input" accept="image/jpeg,image/png,image/webp" class="w-full text-xs">
                            <input type="text" name="cover_caption" value="{{ old('cover_caption') }}" placeholder="Keterangan foto cover (opsional)" class="mt-2 w-full bg-white rounded-lg px-3 py-1.5 text-xs border border-gray-200">
                            <div id="pkg-cover-preview" class="mt-2 hidden">
                                <img src="" alt="Preview Cover" class="h-28 w-full object-cover rounded-xl border border-brown/20">
                            </div>
                        </div>
                        <div class="bg-cream/60 rounded-2xl p-4 border border-brown/10">
                            <label class="text-xs font-semibold text-darkbrown block mb-1">Foto Galeri Tambahan (Bisa pilih banyak sekaligus)</label>
                            <input type="file" name="gallery_images[]" id="pkg-gallery-input" accept="image/jpeg,image/png,image/webp" multiple class="w-full text-xs">
                            <p class="text-[11px] text-muted mt-1">Disarankan total 3-12 foto agar pelanggan melihat detail layanan Anda.</p>
                            <div id="pkg-gallery-preview" class="mt-2 grid grid-cols-3 gap-2"></div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-end">
                    <button type="submit" class="bg-brown hover:bg-darkbrown text-white font-medium py-3 px-8 rounded-xl text-sm">Simpan Paket</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var coverInput = document.getElementById('pkg-cover-input');
        var coverPreview = document.getElementById('pkg-cover-preview');
        if (coverInput && coverPreview) {
            coverInput.addEventListener('change', function () {
                var file = coverInput.files && coverInput.files[0];
                if (!file) {
                    coverPreview.classList.add('hidden');
                    return;
                }
                var reader = new FileReader();
                reader.onload = function (e) {
                    coverPreview.querySelector('img').src = e.target.result;
                    coverPreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            });
        }

        var galleryInput = document.getElementById('pkg-gallery-input');
        var galleryPreview = document.getElementById('pkg-gallery-preview');
        if (galleryInput && galleryPreview) {
            galleryInput.addEventListener('change', function () {
                galleryPreview.innerHTML = '';
                Array.from(galleryInput.files || []).slice(0, 11).forEach(function (file) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'h-16 w-full object-cover rounded-lg border border-brown/20';
                        galleryPreview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            });
        }
    });
    </script>
@endsection
