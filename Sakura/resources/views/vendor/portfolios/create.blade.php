@extends('layouts.vendor')

@section('title', 'Tambah Album Portofolio - Sakura Vendor')

@section('content')
    <div class="max-w-4xl mx-auto w-full">
        @include('vendor.partials.catalog-tabs')

        <div class="mb-6">
            <a href="{{ route('vendor.portfolios.index') }}" class="text-xs text-muted hover:text-brown">&larr; Kembali ke Portofolio</a>
            <h1 class="font-serif text-2xl text-darkbrown mt-2">Tambah Album Portofolio Baru</h1>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">
                <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 lg:p-8 shadow-sm border border-gray-100">
            <form action="{{ route('vendor.portfolios.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Judul Album Acara <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Pernikahan Adat Jawa - Surabaya" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Kota Pelaksanaan <span class="text-red-500">*</span></label>
                        <input type="text" name="city" value="{{ old('city') }}" required placeholder="Contoh: Yogyakarta" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Tanggal Acara</label>
                        <input type="date" name="event_date" value="{{ old('event_date') }}" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Tipe Tempat <span class="text-red-500">*</span></label>
                        <select name="venue_type" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="indoor" {{ old('venue_type') === 'indoor' ? 'selected' : '' }}>Indoor</option>
                            <option value="outdoor" {{ old('venue_type') === 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                            <option value="both" {{ old('venue_type') === 'both' ? 'selected' : '' }}>Both (Indoor &amp; Outdoor)</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Hubungkan ke Paket (Opsional)</label>
                        <select name="package_id" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                            <option value="">-- Tidak terhubung ke paket tertentu --</option>
                            @foreach($packages as $pkg)
                                <option value="{{ $pkg->id }}" {{ old('package_id') == $pkg->id ? 'selected' : '' }}>{{ $pkg->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Deskripsi Singkat Acara</label>
                        <textarea name="description" rows="3" placeholder="Ceritakan konsep acara, jumlah tamu, atau detail dekorasi..." class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 bg-cream/60 rounded-2xl p-4">
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Unggah Foto Album (JPG/PNG/WEBP, maks. 5 MB/file, maks. 20 foto)</label>
                    <input type="file" name="images[]" id="portfolio-create-images" accept="image/jpeg,image/png,image/webp" multiple class="w-full text-xs">
                    <p class="text-[11px] text-muted mt-1">Foto pertama akan otomatis dijadikan cover album dan dapat diubah kapan saja.</p>
                    <div id="portfolio-create-preview" class="mt-3 grid grid-cols-3 sm:grid-cols-5 gap-2"></div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('vendor.portfolios.index') }}" class="px-6 py-3 rounded-xl border border-gray-200 text-sm text-darkbrown">Batal</a>
                    <button type="submit" class="bg-brown hover:bg-darkbrown text-white font-medium py-3 px-8 rounded-xl text-sm">Simpan Album</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('portfolio-create-images');
        var preview = document.getElementById('portfolio-create-preview');
        if (input && preview) {
            input.addEventListener('change', function () {
                preview.innerHTML = '';
                Array.from(input.files || []).slice(0, 20).forEach(function (file) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'h-20 w-full object-cover rounded-lg border border-brown/20';
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            });
        }
    });
    </script>
@endsection
