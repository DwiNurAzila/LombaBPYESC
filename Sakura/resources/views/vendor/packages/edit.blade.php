@extends('layouts.vendor')

@section('title', 'Edit Paket - Sakura Vendor')

@section('content')
    <div class="max-w-3xl mx-auto w-full">
        <div class="mb-6">
            <a href="{{ route('vendor.packages.index') }}" class="text-xs text-muted hover:text-brown flex items-center gap-1 mb-2 transition-colors">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Paket
            </a>
            <h1 class="font-serif text-2xl text-darkbrown">Edit Paket: {{ $package->name }}</h1>
            <p class="text-sm text-muted mt-1">Perbarui informasi paket layanan Anda di bawah ini.</p>
        </div>

        <div class="bg-white rounded-3xl p-6 lg:p-8 shadow-sm border border-gray-100">
            <!-- PENTING: enctype="multipart/form-data" -->
            <form action="{{ route('vendor.packages.update', $package->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')
                
                <!-- Nama & Deskripsi -->
                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Nama Paket <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $package->name) }}" required class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brown/30 border border-transparent focus:border-brown/20 transition-all">
                    @error('name') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Deskripsi Paket <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="3" required class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brown/30 border border-transparent focus:border-brown/20 transition-all">{{ old('description', $package->description) }}</textarea>
                    @error('description') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <!-- Grid: Harga, Kapasitas, Durasi, Lokasi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Harga Dasar (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="base_price" value="{{ old('base_price', $package->base_price) }}" required min="0" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brown/30 border border-transparent focus:border-brown/20 transition-all">
                        @error('base_price') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kapasitas Tamu <span class="text-red-500">*</span></label>
                        <input type="number" name="guest_capacity" value="{{ old('guest_capacity', $package->guest_capacity) }}" required min="1" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brown/30 border border-transparent focus:border-brown/20 transition-all">
                        @error('guest_capacity') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Durasi Layanan (Jam) <span class="text-red-500">*</span></label>
                        <input type="number" name="duration_hours" value="{{ old('duration_hours', $package->duration_hours) }}" required min="1" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brown/30 border border-transparent focus:border-brown/20 transition-all">
                        @error('duration_hours') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Lokasi Utama <span class="text-red-500">*</span></label>
                        <input type="text" name="location" value="{{ old('location', $package->location) }}" required class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brown/30 border border-transparent focus:border-brown/20 transition-all">
                        @error('location') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Checkbox Fasilitas -->
                <div class="pt-2">
                    <label class="text-xs font-semibold text-darkbrown block mb-3">Fasilitas Termasuk</label>
                    <div class="flex flex-col md:flex-row gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="has_catering" value="1" {{ old('has_catering', $package->has_catering) ? 'checked' : '' }} class="rounded border-gray-300 text-brown focus:ring-brown/30 w-4 h-4">
                            <span class="text-sm text-gray-700">Katering</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="has_decoration" value="1" {{ old('has_decoration', $package->has_decoration) ? 'checked' : '' }} class="rounded border-gray-300 text-brown focus:ring-brown/30 w-4 h-4">
                            <span class="text-sm text-gray-700">Dekorasi</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="has_documentation" value="1" {{ old('has_documentation', $package->has_documentation) ? 'checked' : '' }} class="rounded border-gray-300 text-brown focus:ring-brown/30 w-4 h-4">
                            <span class="text-sm text-gray-700">Dokumentasi</span>
                        </label>
                    </div>
                </div>

                <!-- Upload Gambar -->
                <div class="pt-4 border-t border-gray-100">
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Ganti Gambar Cover (Opsional)</label>
                    
                    @if($package->galleries->first())
                        <div class="mb-2">
                            <img src="{{ Storage::url($package->galleries->first()->file_path) }}" alt="Cover" class="h-24 rounded-lg object-cover border border-gray-200">
                        </div>
                    @endif
                    
                    <input type="file" name="cover_image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-peach file:text-darkbrown hover:file:bg-peach/80 transition-all border border-gray-200 rounded-xl p-1.5">
                    <p class="text-[10px] text-muted mt-1">Biarkan kosong jika tidak ingin mengubah gambar. Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                    @error('cover_image') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-end">
                    <button type="submit" class="bg-brown hover:bg-darkbrown text-white font-medium py-3 px-8 rounded-xl transition-all shadow-md hover:shadow-lg text-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection