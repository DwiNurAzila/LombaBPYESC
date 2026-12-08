@extends('layouts.main')

@section('title', 'Masuk - Sakura')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">

        <!-- Panel Kiri -->
        <section class="relative bg-peach rounded-3xl p-6 lg:p-8 flex flex-col justify-between min-h-[600px] overflow-hidden shadow-[0_20px_50px_-12px_rgba(140,106,79,0.15)] border border-white/40">

            <div class="absolute -top-10 -right-10 w-64 h-64 opacity-30 pointer-events-none mix-blend-multiply">
                <img src="https://images.unsplash.com/photo-1526047932273-341f2a7631f9?q=80&w=1000&auto=format&fit=crop" alt="Floral Background" class="w-full h-full object-cover rounded-full blur-[2px]">
            </div>
            <div class="absolute -bottom-20 -left-10 w-80 h-80 opacity-20 pointer-events-none mix-blend-multiply">
                <img src="https://images.unsplash.com/photo-1490750967868-88cb4ecb07e6?q=80&w=1000&auto=format&fit=crop" alt="Floral Background 2" class="w-full h-full object-cover rounded-full blur-[2px]">
            </div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 bg-white/70 backdrop-blur-sm border border-white rounded-full px-4 py-1.5 text-xs text-darkbrown shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    PORTAL AUTENTIKASI SAKURA
                </div>

                <h1 class="font-serif text-4xl lg:text-5xl xl:text-6xl leading-tight text-darkbrown mt-4 lg:mt-6 drop-shadow-sm">
                    Kembali<br>Menyusun Hari<br>Bahagia.
                </h1>

                <p class="mt-4 lg:mt-6 text-sm text-muted max-w-md leading-relaxed">
                    Satu portal masuk untuk Calon Pengantin, Mitra Vendor Terverifikasi, dan Administrator Sakura.
                </p>

                <div class="grid grid-cols-3 gap-3 mt-6 lg:mt-8">
                    <div class="bg-white rounded-2xl p-3 lg:p-4 border border-white/60 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <div class="w-8 h-8 rounded-full bg-peach flex items-center justify-center mb-2 lg:mb-3 shadow-inner">
                            <svg class="w-4 h-4 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <p class="text-[11px] lg:text-xs font-semibold text-darkbrown">Proteksi Escrow</p>
                        <p class="text-[9px] lg:text-[10px] text-muted mt-1 leading-relaxed">Dana aman hingga acara terkonfirmasi.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-3 lg:p-4 border border-white/60 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <div class="w-8 h-8 rounded-full bg-peach flex items-center justify-center mb-2 lg:mb-3 shadow-inner">
                            <svg class="w-4 h-4 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 7h6m-6 4h6m-6 4h6M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <p class="text-[11px] lg:text-xs font-semibold text-darkbrown">Anggaran Otomatis</p>
                        <p class="text-[9px] lg:text-[10px] text-muted mt-1 leading-relaxed">Simulasi biaya riil tanpa selisih.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-3 lg:p-4 border border-white/60 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <div class="w-8 h-8 rounded-full bg-peach flex items-center justify-center mb-2 lg:mb-3 shadow-inner">
                            <svg class="w-4 h-4 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <p class="text-[11px] lg:text-xs font-semibold text-darkbrown">Vendor Terverifikasi</p>
                        <p class="text-[9px] lg:text-[10px] text-muted mt-1 leading-relaxed">Legalitas & portofolio teruji.</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 bg-white/95 backdrop-blur-sm rounded-2xl p-4 lg:p-5 mt-6 flex gap-3 lg:gap-4 items-start shadow-lg border border-white shrink-0">
                <div class="w-12 h-12 lg:w-16 lg:h-16 rounded-lg overflow-hidden flex-shrink-0 shadow-md">
                    <img src="https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=200&auto=format&fit=crop" alt="Wedding Couple" class="w-full h-full object-cover">
                </div>
                <div>
                    <div class="flex items-center gap-1 text-yellow-500 text-xs">
                        ★★★★★ <span class="text-muted ml-1">5.0 / 5.0</span>
                    </div>
                    <p class="font-serif italic text-xs lg:text-sm text-darkbrown mt-1 leading-snug">"Sakura menghadirkan ketenangan dalam memilih WO tradisional yang amanah dan transparan."</p>
                    <p class="text-[9px] lg:text-[10px] text-muted mt-2">Andini & Raditya — Jakarta Selatan</p>
                </div>
            </div>
        </section>

        <!-- Panel Kanan (Form Login Terpadu) -->
        <section class="bg-white rounded-3xl p-6 lg:p-8 flex flex-col justify-center min-h-[600px] shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] border border-gray-100">

            <h2 class="font-serif text-2xl lg:text-3xl text-darkbrown shrink-0">Selamat Datang</h2>
            <p class="text-xs lg:text-sm text-muted mt-1 mb-4 shrink-0">Masuk sebagai Pelanggan, Mitra Vendor, atau Admin.</p>

            <!-- KOTAK STATUS SUKSES -->
            @if (session('status'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-3 rounded-r-xl mb-4 text-xs lg:text-sm shrink-0">
                    {{ session('status') }}
                </div>
            @endif

            <!-- KOTAK ERROR -->
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded-r-xl mb-4 text-xs lg:text-sm shrink-0">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-3 lg:space-y-4 shrink-0">
                @csrf
                <div>
                    <label class="text-xs font-medium text-darkbrown">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@sakura.test" class="mt-1 w-full bg-cream rounded-xl px-4 py-2.5 lg:py-3 text-xs lg:text-sm outline-none focus:ring-2 focus:ring-brown/30 placeholder:text-muted/60 shadow-inner border @error('email') border-red-500 @else border-transparent @enderror focus:border-brown/20 transition-all">
                    @error('email')
                        <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <div class="flex justify-between items-center">
                        <label class="text-xs font-medium text-darkbrown">Password</label>
                        <a href="{{ route('password.request') }}" class="text-[10px] lg:text-[11px] text-brown hover:underline">Lupa Password?</a>
                    </div>
                    <div class="relative mt-1">
                        <input type="password" id="password-login" name="password" required placeholder="Masukkan password Anda" class="w-full bg-cream rounded-xl px-4 py-2.5 lg:py-3 text-xs lg:text-sm outline-none focus:ring-2 focus:ring-brown/30 placeholder:text-muted/60 pr-12 shadow-inner border @error('password') border-red-500 @else border-transparent @enderror focus:border-brown/20 transition-all">
                        <button type="button" data-toggle-password="password-login" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-darkbrown transition-colors">
                            <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-xs text-muted cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-brown focus:ring-brown/30">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="w-full bg-brown hover:bg-darkbrown text-white font-medium py-2.5 lg:py-3.5 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 text-xs lg:text-sm hover:-translate-y-0.5">
                    Masuk ke Sakura →
                </button>
            </form>

            <!-- Tautan Registrasi Pelanggan & Vendor di Halaman Login -->
            <div class="mt-6 pt-5 border-t border-gray-100 shrink-0">
                <p class="text-center text-xs text-muted mb-3">Belum memiliki akun? Pilih jenis pendaftaran:</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a href="{{ route('register') }}" class="flex items-center justify-center gap-2 border border-brown/30 bg-cream hover:bg-peach/60 text-darkbrown text-xs font-semibold py-2.5 px-4 rounded-xl transition-colors">
                        Daftar Pelanggan
                    </a>
                    <a href="{{ route('register.vendor') }}" class="flex items-center justify-center gap-2 border border-darkbrown/20 bg-white hover:bg-cream text-darkbrown text-xs font-semibold py-2.5 px-4 rounded-xl transition-colors">
                        Daftar Mitra Vendor
                    </a>
                </div>
            </div>

            <!-- TOMBOL TESTING DEMO (Hanya muncul di local) -->
            @if(app()->environment('local'))
            <div class="mt-5 pt-4 border-t border-dashed border-gray-300 shrink-0">
                <p class="text-[10px] text-center text-gray-400 mb-2 uppercase tracking-widest">Demo Akun (Local Testing)</p>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="autoFillLogin('pelanggan')" class="bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100 text-[11px] font-medium py-2 px-2 rounded-lg transition-colors">
                        Pelanggan
                    </button>
                    <button type="button" onclick="autoFillLogin('vendor_approved')" class="bg-green-50 text-green-700 border border-green-200 hover:bg-green-100 text-[11px] font-medium py-2 px-2 rounded-lg transition-colors">
                        Vendor (Approved)
                    </button>
                    <button type="button" onclick="autoFillLogin('vendor_pending')" class="bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 text-[11px] font-medium py-2 px-2 rounded-lg transition-colors">
                        Vendor (Pending)
                    </button>
                    <button type="button" onclick="autoFillLogin('admin')" class="bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100 text-[11px] font-medium py-2 px-2 rounded-lg transition-colors">
                        Admin
                    </button>
                </div>
            </div>
            @endif

            <div class="flex items-start gap-2 mt-4 lg:mt-6 text-[10px] lg:text-[11px] text-muted shrink-0">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Privasi dan akses peran Anda dilindungi validasi sisi server.
            </div>
        </section>
    </div>
@endsection

@if(app()->environment('local'))
    <script src="{{ asset('js/testing-autofill.js') }}"></script>
@endif
