@extends('layouts.main')

@section('title', 'Daftar Vendor - Sakura')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-stretch">

        <!-- Panel Kiri -->
        <section class="relative bg-peach rounded-3xl p-6 lg:p-8 flex flex-col justify-between overflow-hidden shadow-[0_20px_50px_-12px_rgba(140,106,79,0.15)] border border-white/40">

            <div class="absolute -top-10 -right-10 w-64 h-64 opacity-20 pointer-events-none mix-blend-multiply">
                <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?q=80&w=1000&auto=format&fit=crop" alt="Floral Background" class="w-full h-full object-cover rounded-full blur-[2px]">
            </div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 bg-white/70 backdrop-blur-sm border border-white rounded-full px-4 py-1.5 text-xs text-darkbrown shadow-sm w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-brown"></span>
                    PENDAFTARAN MITRA RESMI
                </div>

                <h1 class="font-serif text-3xl lg:text-4xl leading-tight text-darkbrown mt-3 lg:mt-4 drop-shadow-sm">
                    Bergabung Bersama<br>Ekosistem Vendor<br>Terkurasi.
                </h1>

                <p class="mt-3 lg:mt-4 text-sm text-muted max-w-md leading-relaxed">
                    Daftarkan usaha wedding organizer Anda, lengkapi validasi perusahaan, dan kelola paket layanan setelah disetujui admin.
                </p>

                <div class="relative mt-5 rounded-2xl overflow-hidden shadow-lg border border-white/60 group">
                    <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?q=80&w=1000&auto=format&fit=crop" alt="Vendor Meeting" class="w-full h-40 lg:h-48 object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-darkbrown/90 to-transparent flex flex-col justify-end p-4">
                        <p class="text-[9px] font-semibold tracking-widest text-white/80 uppercase mb-1">Kurasi Mitra Sakura</p>
                        <p class="font-serif text-base lg:text-lg text-white leading-tight">Ruang Eksklusif untuk Atelier & WO Terverifikasi</p>
                    </div>
                </div>

                <div class="mt-4 space-y-2">
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl p-3 flex items-center gap-3 border border-white/60 shadow-sm">
                        <div class="w-8 h-8 rounded-full bg-peach flex items-center justify-center shrink-0">
                            <span class="text-xs font-bold text-brown">1</span>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-darkbrown">Registrasi Akun & Perusahaan</p>
                            <p class="text-[10px] text-muted">Status awal unverified sebelum dokumen diunggah.</p>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl p-3 flex items-center gap-3 border border-white/60 shadow-sm">
                        <div class="w-8 h-8 rounded-full bg-peach flex items-center justify-center shrink-0">
                            <span class="text-xs font-bold text-brown">2</span>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-darkbrown">Unggah Dokumen Validasi</p>
                            <p class="text-[10px] text-muted">Dokumen wajib diperiksa oleh admin Sakura.</p>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl p-3 flex items-center gap-3 border border-white/60 shadow-sm">
                        <div class="w-8 h-8 rounded-full bg-peach flex items-center justify-center shrink-0">
                            <span class="text-xs font-bold text-brown">3</span>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-darkbrown">Kelola Paket & Konsultasi</p>
                            <p class="text-[10px] text-muted">Menu CRUD paket otomatis terbuka setelah status approved.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Panel Kanan (Form Registrasi Vendor) -->
        <section class="bg-white rounded-3xl p-6 lg:p-8 flex flex-col justify-center shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] border border-gray-100 py-8 lg:py-10">

            <h2 class="font-serif text-2xl lg:text-3xl text-darkbrown shrink-0">Daftar Akun Mitra Vendor</h2>
            <p class="text-xs lg:text-sm text-muted mt-1 mb-4 shrink-0">Lengkapi data penanggung jawab dan perusahaan Anda.</p>

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded-r-xl mb-4 text-xs lg:text-sm shrink-0">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.vendor') }}" class="space-y-4 shrink-0">
                @csrf

                <!-- Nama Penanggung Jawab -->
                <div>
                    <label class="text-[11px] font-semibold tracking-wider text-darkbrown uppercase">Nama Lengkap <span class="text-brown">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Ayu Rahma" class="mt-1 w-full bg-cream rounded-xl px-4 py-2.5 text-xs lg:text-sm outline-none focus:ring-2 focus:ring-brown/30 placeholder:text-muted/60 shadow-inner border @error('name') border-red-500 @else border-transparent @enderror focus:border-brown/20 transition-all">
                    @error('name')
                        <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Nama Perusahaan -->
                <div>
                    <label class="text-[11px] font-semibold tracking-wider text-darkbrown uppercase">Nama Perusahaan / Brand WO <span class="text-brown">*</span></label>
                    <input type="text" name="company_name" value="{{ old('company_name') }}" required placeholder="Contoh: Sekar Jagad Wedding Organizer" class="mt-1 w-full bg-cream rounded-xl px-4 py-2.5 text-xs lg:text-sm outline-none focus:ring-2 focus:ring-brown/30 placeholder:text-muted/60 shadow-inner border @error('company_name') border-red-500 @else border-transparent @enderror focus:border-brown/20 transition-all">
                    @error('company_name')
                        <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Jabatan (Opsional) & No. HP -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="text-[11px] font-semibold tracking-wider text-darkbrown uppercase">Jabatan</label>
                        <input type="text" name="position" value="{{ old('position') }}" placeholder="Owner / Manager" class="mt-1 w-full bg-cream rounded-xl px-4 py-2.5 text-xs lg:text-sm outline-none focus:ring-2 focus:ring-brown/30 placeholder:text-muted/60 shadow-inner border @error('position') border-red-500 @else border-transparent @enderror focus:border-brown/20 transition-all">
                        @error('position')
                            <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="text-[11px] font-semibold tracking-wider text-darkbrown uppercase">Nomor HP / WhatsApp <span class="text-brown">*</span></label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="081234567890" class="mt-1 w-full bg-cream rounded-xl px-4 py-2.5 text-xs lg:text-sm outline-none focus:ring-2 focus:ring-brown/30 placeholder:text-muted/60 shadow-inner border @error('whatsapp') border-red-500 @else border-transparent @enderror focus:border-brown/20 transition-all">
                        @error('whatsapp')
                            <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Email Bisnis -->
                <div>
                    <label class="text-[11px] font-semibold tracking-wider text-darkbrown uppercase">Email <span class="text-brown">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@perusahaanwo.co.id" class="mt-1 w-full bg-cream rounded-xl px-4 py-2.5 text-xs lg:text-sm outline-none focus:ring-2 focus:ring-brown/30 placeholder:text-muted/60 shadow-inner border @error('email') border-red-500 @else border-transparent @enderror focus:border-brown/20 transition-all">
                    @error('email')
                        <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password & Konfirmasi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="text-[11px] font-semibold tracking-wider text-darkbrown uppercase">Password <span class="text-brown">*</span></label>
                        <div class="relative mt-1">
                            <input type="password" id="password-reg-vendor" name="password" required placeholder="Minimal 8 karakter" class="w-full bg-cream rounded-xl px-4 pr-10 py-2.5 text-xs lg:text-sm outline-none focus:ring-2 focus:ring-brown/30 placeholder:text-muted/60 shadow-inner border @error('password') border-red-500 @else border-transparent @enderror focus:border-brown/20 transition-all">
                            <button type="button" data-toggle-password="password-reg-vendor" class="absolute inset-y-0 right-0 pr-3 flex items-center text-muted hover:text-darkbrown transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="text-[11px] font-semibold tracking-wider text-darkbrown uppercase">Konfirmasi Password <span class="text-brown">*</span></label>
                        <div class="relative mt-1">
                            <input type="password" id="password-confirm-vendor" name="password_confirmation" required placeholder="Ulangi password Anda" class="w-full bg-cream rounded-xl px-4 pr-10 py-2.5 text-xs lg:text-sm outline-none focus:ring-2 focus:ring-brown/30 placeholder:text-muted/60 shadow-inner border border-transparent focus:border-brown/20 transition-all">
                            <button type="button" data-toggle-password="password-confirm-vendor" class="absolute inset-y-0 right-0 pr-3 flex items-center text-muted hover:text-darkbrown transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-brown hover:bg-darkbrown text-white font-medium py-3 lg:py-3.5 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 text-xs lg:text-sm mt-2 hover:-translate-y-0.5">
                    Daftar Sebagai Mitra Vendor →
                </button>
            </form>

            <p class="text-center text-xs lg:text-sm text-muted mt-5 shrink-0">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="text-brown font-medium hover:underline">Masuk di sini</a>
            </p>

        </section>
    </div>
@endsection
