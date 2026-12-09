@extends('layouts.vendor')

@section('title', 'Edit Paket - Sakura Vendor')

@section('content')
    <div class="max-w-4xl mx-auto w-full">
        <div class="mb-6">
            <a href="{{ route('vendor.packages.index') }}" class="text-xs text-muted hover:text-brown">&larr; Kembali ke Daftar Paket</a>
            <h1 class="font-serif text-2xl text-darkbrown mt-2">Edit Paket: {{ $package->name }}</h1>
        </div>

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
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Durasi Layanan (Jam) <span class="text-red-500">*</span></label>
                        <input type="number" name="duration_hours" value="{{ old('duration_hours', $package->duration_hours) }}" required min="1" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Status <span class="text-red-500">*</span></label>
                        <select name="status" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="active" {{ old('status', $package->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="draft" {{ old('status', $package->status) === 'draft' ? 'selected' : '' }}>Draft</option>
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

                <div class="pt-4 border-t border-gray-100">
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Ganti Foto Cover (Opsional)</label>
                    @if($package->coverUrl())
                        <img src="{{ $package->coverUrl() }}" alt="Cover" class="h-24 rounded-lg object-cover mb-2">
                    @endif
                    <input type="file" name="cover_image" accept="image/*" class="w-full text-xs">
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-end">
                    <button type="submit" class="bg-brown hover:bg-darkbrown text-white font-medium py-3 px-8 rounded-xl text-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
