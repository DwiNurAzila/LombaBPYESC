<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sakura - Wedding Companion')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body class="bg-white font-sans text-textdark min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="w-full bg-cream border-b border-brown/10 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 h-20 flex items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 overflow-hidden rounded-lg flex items-center justify-center bg-[#FDF8F0] shadow-sm border border-gray-100">
                    <img src="{{ asset('images/logos/logo-sakura.jpeg') }}" alt="Logo Sakura" class="w-full h-full object-cover">
                </div>
                <div class="text-xl font-serif font-semibold text-darkbrown leading-tight">Sakura<span class="block text-[9px] font-sans font-normal tracking-widest text-muted uppercase">Wedding Companion</span></div>
            </div>

            <!-- Menu Tengah -->
            <nav class="hidden lg:flex items-center gap-8 text-sm font-medium text-muted">
                <a href="{{ route('home') }}" class="hover:text-darkbrown transition-colors">Beranda</a>
                <a href="{{ route('pelanggan.kalkulator') }}" class="hover:text-darkbrown transition-colors">Kalkulator Anggaran</a>
                <a href="{{ route('pelanggan.vendors') }}" class="hover:text-darkbrown transition-colors">Jelajahi Vendor</a>
                <a href="{{ route('pelanggan.inspirasi.index') }}" class="hover:text-darkbrown transition-colors">Inspirasi</a>
                <a href="{{ route('pelanggan.tentang') }}" class="text-darkbrown border-b-2 border-brown pb-1">Tentang Kami</a>
            </nav>

            <!-- Profil Kanan -->
            <div class="flex items-center gap-4">
                @auth
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-peach flex items-center justify-center text-brown font-bold text-sm border border-brown/20">
                            {{ substr(Auth::user()->name, 0, 2) }}
                        </div>
                        <div class="hidden md:block">
                            <p class="text-sm font-semibold text-darkbrown leading-tight">{{ Auth::user()->couple_name ?? Auth::user()->name }}</p>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-[10px] text-muted hover:text-red-500">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-darkbrown hover:text-brown">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-brown hover:bg-darkbrown text-white text-sm font-medium py-2 px-5 rounded-lg transition-all">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-cream border-t border-brown/10 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <div class="md:col-span-2">
                    <div class="text-3xl font-serif font-semibold text-darkbrown mb-4">Sakura</div>
                    <p class="text-sm text-muted leading-relaxed max-w-sm">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi in rutrum dolor, id mollis orci. Praesent eget mi ullamcorper, mattis ipsum ut, tempus sem. Vivamus rhoncus id lacus eu auctor.
                    </p>
                </div>
                <div>
                    <h4 class="text-xs font-bold tracking-wider text-darkbrown uppercase mb-4">Eksplorasi</h4>
                    <ul class="space-y-2 text-sm text-muted">
                        <li><a href="#" class="hover:text-brown">Katalog Vendor</a></li>
                        <li><a href="#" class="hover:text-brown">Matriks Paket</a></li>
                        <li><a href="#" class="hover:text-brown">Simulasi Real-Time</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-bold tracking-wider text-darkbrown uppercase mb-4">Dukungan</h4>
                    <ul class="space-y-2 text-sm text-muted">
                        <li><a href="#" class="hover:text-brown">Konseling Kurator</a></li>
                        <li><a href="#" class="hover:text-brown">Pusat Bantuan</a></li>
                        <li>Senin - Sabtu, 09:00-18:00 WIB</li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-brown/10 flex flex-col md:flex-row justify-between items-center gap-4 text-[11px] text-muted">
                <p>&copy; 2026 SAKURA Research. Hak Cipta Dilindungi Undang-Undang. Data komparasi vendor diperbarui secara berkala melalui audit independen.</p>
                <p>Kompensasi komisi vendor 0% tanpa mark-up terselubung.</p>
            </div>
        </div>
    </footer>

</body>
</html>