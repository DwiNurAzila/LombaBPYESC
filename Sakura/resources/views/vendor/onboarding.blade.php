@extends('layouts.vendor')

@section('title', 'Validasi Perusahaan - Sakura Vendor')

@section('content')
    <div class="max-w-4xl mx-auto w-full">

        <div class="mb-8">
            <h1 class="font-serif text-3xl text-darkbrown mb-2">Validasi Perusahaan</h1>
            <p class="text-muted text-sm">Lengkapi profil perusahaan, rekening pencairan, dan unggah dokumen wajib untuk membuka akses CRUD paket.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">
                <p class="font-semibold mb-1">Periksa kembali data Anda:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($vendor && $vendor->isPending())
            <div class="bg-amber-50 border border-amber-200 p-8 rounded-3xl shadow-sm">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="flex-1">
                        <span class="inline-block bg-amber-200/70 text-amber-900 text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full mb-2">Status: Pending</span>
                        <h3 class="text-xl font-serif font-semibold text-amber-900 mb-1">Menunggu Verifikasi Admin</h3>
                        <p class="text-sm text-amber-800">Pengajuan dokumen untuk <strong>{{ $vendor->brand_name }}</strong> telah diterima pada {{ $latestVerification?->submitted_at?->format('d M Y H:i') ?? '-' }} dan sedang diperiksa oleh Admin.</p>

                        @if($latestVerification && $latestVerification->details->isNotEmpty())
                            <div class="mt-5 bg-white rounded-2xl p-4 border border-amber-200/70">
                                <p class="text-xs font-semibold text-darkbrown uppercase mb-3">Dokumen yang Diunggah:</p>
                                <div class="space-y-2">
                                    @foreach($latestVerification->details as $detail)
                                        <div class="flex items-center justify-between text-sm py-1.5 border-b border-gray-100 last:border-0">
                                            <span class="font-medium text-darkbrown">{{ $detail->document?->name ?? 'Dokumen' }}</span>
                                            <a href="{{ route('vendor.onboarding.document', $detail) }}" target="_blank" class="text-xs text-brown hover:underline font-medium">Lihat File</a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        @elseif($vendor && $vendor->isApproved())
            <div class="bg-green-50 border border-green-200 p-8 rounded-3xl shadow-sm">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="flex-1">
                        <span class="inline-block bg-green-200/70 text-green-900 text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full mb-2">Status: Approved</span>
                        <h3 class="text-xl font-serif font-semibold text-green-900 mb-1">Perusahaan Terverifikasi</h3>
                        <p class="text-sm text-green-800">Selamat! Perusahaan <strong>{{ $vendor->brand_name }}</strong> telah disetujui admin. Anda kini memiliki akses penuh untuk mengelola paket layanan.</p>

                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3 bg-white rounded-2xl p-4 border border-green-200/70 text-xs">
                            <div><span class="text-muted">NIB:</span> <strong class="text-darkbrown">{{ $vendor->nib ?? '-' }}</strong></div>
                            <div><span class="text-muted">WhatsApp Bisnis:</span> <strong class="text-darkbrown">{{ $vendor->business_whatsapp ?? '-' }}</strong></div>
                            <div><span class="text-muted">Rekening:</span> <strong class="text-darkbrown">{{ $vendor->bank_name ?? '-' }} - {{ $vendor->bank_account_number ?? '-' }}</strong></div>
                            <div><span class="text-muted">Atas Nama:</span> <strong class="text-darkbrown">{{ $vendor->bank_account_holder ?? '-' }}</strong></div>
                        </div>

                        @if($latestVerification && $latestVerification->details->isNotEmpty())
                            <div class="mt-4 bg-white rounded-2xl p-4 border border-green-200/70">
                                <p class="text-xs font-semibold text-darkbrown uppercase mb-2">Dokumen Terverifikasi:</p>
                                <div class="space-y-1.5">
                                    @foreach($latestVerification->details as $detail)
                                        <div class="flex items-center justify-between text-xs py-1 border-b border-gray-100 last:border-0">
                                            <span>{{ $detail->document?->name ?? 'Dokumen' }}</span>
                                            <a href="{{ route('vendor.onboarding.document', $detail) }}" target="_blank" class="text-brown hover:underline">Lihat File</a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="mt-5">
                            <a href="{{ route('vendor.packages.index') }}" class="inline-block bg-green-700 hover:bg-green-800 text-white text-sm font-medium px-6 py-2.5 rounded-xl transition-colors">
                                Kelola Paket Layanan →
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profil Katalog Vendor: Logo, Banner & Deskripsi -->
            <div class="mt-6 bg-white rounded-3xl p-6 lg:p-8 shadow-sm border border-gray-100">
                <div class="mb-5">
                    <h2 class="font-serif text-xl text-darkbrown">Tampilan Profil Katalog (Logo &amp; Banner)</h2>
                    <p class="text-xs text-muted mt-1">Atur logo, banner profil, dan deskripsi perusahaan yang ditampilkan pada Katalog Vendor untuk calon pelanggan.</p>
                </div>

                <form method="POST" action="{{ route('vendor.onboarding.branding') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-cream/60 rounded-2xl p-4 border border-brown/10">
                            <label class="text-xs font-semibold text-darkbrown block mb-2">Logo Perusahaan (JPG/PNG/WEBP, maks. 5 MB)</label>
                            @if($vendor->logoUrl())
                                <img src="{{ $vendor->logoUrl() }}" alt="Logo {{ $vendor->brand_name }}" class="w-20 h-20 rounded-2xl object-cover border border-gray-200 mb-3 bg-white">
                            @endif
                            <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="w-full text-xs">
                        </div>
                        <div class="bg-cream/60 rounded-2xl p-4 border border-brown/10">
                            <label class="text-xs font-semibold text-darkbrown block mb-2">Banner Profil Vendor (JPG/PNG/WEBP, maks. 5 MB)</label>
                            @if($vendor->coverBannerUrl())
                                <img src="{{ $vendor->coverBannerUrl() }}" alt="Banner {{ $vendor->brand_name }}" class="w-full h-24 rounded-2xl object-cover border border-gray-200 mb-3">
                            @endif
                            <input type="file" name="banner" accept="image/jpeg,image/png,image/webp" class="w-full text-xs">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-semibold text-darkbrown block mb-1">Kota / Alamat Studio</label>
                            <input type="text" name="address" value="{{ old('address', $vendor->address) }}" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-darkbrown block mb-1">Media Sosial</label>
                            <input type="text" name="social_media" value="{{ old('social_media', $vendor->social_media) }}" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-semibold text-darkbrown block mb-1">Deskripsi Profil Perusahaan</label>
                            <textarea name="description" rows="3" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm">{{ old('description', $vendor->description) }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-sm font-medium px-6 py-2.5 rounded-xl transition-colors">
                            Simpan Profil &amp; Banner
                        </button>
                    </div>
                </form>
            </div>

        @else
            @if($vendor && $vendor->isRejected())
                <div class="bg-red-50 border border-red-200 p-6 rounded-2xl mb-6">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <h3 class="text-lg font-semibold text-red-800">Pengajuan Ditolak (Rejected)</h3>
                    </div>
                    <p class="text-sm text-red-700 mb-1">Alasan Penolakan: <strong>{{ $vendor->rejection_reason ?? 'Dokumen belum sesuai ketentuan.' }}</strong></p>
                    <p class="text-xs text-red-600">Silakan perbaiki data dan unggah ulang dokumen wajib di bawah ini untuk mengajukan verifikasi kembali.</p>
                </div>
            @endif

            <div class="bg-white rounded-3xl p-6 lg:p-8 shadow-sm border border-gray-100">
                <form method="POST" action="{{ route('vendor.onboarding.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <h2 class="font-serif text-xl text-darkbrown mb-4">1. Profil Perusahaan & Rekening</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-semibold text-darkbrown block mb-1">Nama Perusahaan / Brand <span class="text-red-500">*</span></label>
                                <input type="text" name="brand_name" value="{{ old('brand_name', $vendor->brand_name ?? '') }}" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brown/30">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-darkbrown block mb-1">Nomor WhatsApp Bisnis <span class="text-red-500">*</span></label>
                                <input type="text" name="business_whatsapp" value="{{ old('business_whatsapp', $vendor->business_whatsapp ?? Auth::user()->whatsapp) }}" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brown/30">
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-xs font-semibold text-darkbrown block mb-1">Alamat Perusahaan / Studio <span class="text-red-500">*</span></label>
                                <textarea name="address" rows="2" required class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brown/30">{{ old('address', $vendor->address ?? '') }}</textarea>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-darkbrown block mb-1">Nomor NIB</label>
                                <input type="text" name="nib" value="{{ old('nib', $vendor->nib ?? '') }}" placeholder="Nomor Induk Berusaha" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brown/30">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-darkbrown block mb-1">NPWP</label>
                                <input type="text" name="npwp" value="{{ old('npwp', $vendor->npwp ?? '') }}" placeholder="NPWP Perusahaan / Pemilik" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brown/30">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-darkbrown block mb-1">Nama Bank <span class="text-red-500">*</span></label>
                                <input type="text" name="bank_name" value="{{ old('bank_name', $vendor->bank_name ?? '') }}" required placeholder="Contoh: BCA / Mandiri" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brown/30">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-darkbrown block mb-1">Nomor Rekening <span class="text-red-500">*</span></label>
                                <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $vendor->bank_account_number ?? '') }}" required placeholder="Contoh: 1234567890" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brown/30">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-darkbrown block mb-1">Nama Pemilik Rekening <span class="text-red-500">*</span></label>
                                <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $vendor->bank_account_holder ?? '') }}" required placeholder="Sesuai buku tabungan" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brown/30">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-darkbrown block mb-1">Instagram / Website</label>
                                <input type="text" name="social_media" value="{{ old('social_media', $vendor->social_media ?? '') }}" placeholder="@akunwo" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brown/30">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <h2 class="font-serif text-xl text-darkbrown mb-1">2. Unggah Dokumen Verifikasi</h2>
                        <p class="text-xs text-muted mb-4">Format yang diizinkan: PDF, JPG, atau PNG (maksimal 2-5 MB per file). File disimpan secara privat dan terenkripsi nama filenya.</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @forelse($documents as $doc)
                                <div class="bg-cream/60 rounded-2xl p-4 border border-peach/70">
                                    <label class="text-xs font-semibold text-darkbrown block mb-1">
                                        {{ $doc->name }}
                                        @if($doc->is_required)
                                            <span class="text-red-500">*</span>
                                        @else
                                            <span class="text-[10px] font-normal text-muted">(Opsional)</span>
                                        @endif
                                    </label>
                                    @if($doc->description)
                                        <p class="text-[11px] text-muted mb-2">{{ $doc->description }}</p>
                                    @endif
                                    <input type="file" name="documents[{{ $doc->id }}]" accept=".pdf,.jpg,.jpeg,.png" {{ $doc->is_required ? 'required' : '' }} class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-peach file:text-darkbrown hover:file:bg-peach/80 border border-gray-200 bg-white rounded-xl p-1.5">
                                    <p class="text-[10px] text-muted mt-1">Maksimal {{ number_format($doc->max_size_kb / 1024, 1) }} MB (PDF/JPG/PNG)</p>
                                    @error("documents.{$doc->id}")
                                        <span class="text-red-500 text-[10px] block mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            @empty
                                <div class="col-span-full text-sm text-muted bg-cream rounded-xl p-4">
                                    Belum ada daftar dokumen wajib yang dikonfigurasi oleh Admin.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="bg-brown hover:bg-darkbrown text-white font-medium py-3 px-8 rounded-xl transition-all shadow-md hover:shadow-lg text-sm">
                            Kirim Pengajuan Validasi →
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
@endsection
