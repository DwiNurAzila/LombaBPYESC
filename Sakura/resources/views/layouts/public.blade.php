<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sakura - Wedding Companion')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logos/logo-sakura.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body class="bg-white font-sans text-textdark min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="w-full bg-cream border-b border-brown/10 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-10 h-10 overflow-hidden rounded-lg flex items-center justify-center bg-[#FDF8F0] shadow-sm border border-gray-100 group-hover:shadow-md transition-all">
                    <img src="{{ asset('images/logos/logo-sakura.jpeg') }}" alt="Logo Sakura" class="w-full h-full object-cover">
                </div>
                <div class="text-xl font-serif font-semibold text-darkbrown leading-tight">Sakura<span class="block text-[9px] font-sans font-normal tracking-widest text-muted uppercase">Wedding Companion</span></div>
            </a>

            <!-- Menu Tengah (Sesuai Role) -->
            <nav class="hidden lg:flex items-center gap-7 text-sm font-medium text-muted">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-darkbrown border-b-2 border-brown pb-1' : 'hover:text-darkbrown transition-colors' }}">Dashboard</a>
                @if(!Auth::check() || Auth::user()->isPelanggan())
                    @php
                        $isPaketActive = request()->routeIs('pelanggan.katalog') || request()->routeIs('pelanggan.paket.*') || request()->routeIs('pelanggan.kalkulator*') || request()->routeIs('pelanggan.pembanding');
                        $isPesananActive = request()->routeIs('pelanggan.konsultasi*') || request()->routeIs('pelanggan.pesanan*') || request()->routeIs('pelanggan.transaksi.*') || request()->routeIs('pelanggan.riwayat');
                    @endphp

                    <!-- Dropdown Paket -->
                    <div class="relative nav-dropdown-container">
                        <button type="button" onclick="toggleNavDropdown('paket-dropdown-menu')" class="inline-flex items-center gap-1 focus:outline-none {{ $isPaketActive ? 'text-darkbrown border-b-2 border-brown pb-1' : 'hover:text-darkbrown transition-colors' }}">
                            <span>Paket</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="paket-dropdown-menu" class="nav-dropdown-menu hidden absolute left-0 mt-3 w-52 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.15)] border border-gray-100 py-2 z-50">
                            <a href="{{ route('pelanggan.katalog') }}" class="block px-4 py-2.5 text-sm {{ request()->routeIs('pelanggan.katalog') || request()->routeIs('pelanggan.paket.*') ? 'bg-cream text-darkbrown font-semibold' : 'text-gray-600 hover:bg-cream hover:text-darkbrown' }} transition-colors">
                                Katalog Paket
                            </a>
                            <a href="{{ route('pelanggan.kalkulator') }}" class="block px-4 py-2.5 text-sm {{ request()->routeIs('pelanggan.kalkulator*') ? 'bg-cream text-darkbrown font-semibold' : 'text-gray-600 hover:bg-cream hover:text-darkbrown' }} transition-colors">
                                Kalkulator
                            </a>
                            <a href="{{ route('pelanggan.pembanding') }}" class="block px-4 py-2.5 text-sm {{ request()->routeIs('pelanggan.pembanding') ? 'bg-cream text-darkbrown font-semibold' : 'text-gray-600 hover:bg-cream hover:text-darkbrown' }} transition-colors">
                                Pembanding
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('pelanggan.inspirasi.index') }}" class="{{ request()->routeIs('pelanggan.inspirasi.*') ? 'text-darkbrown border-b-2 border-brown pb-1' : 'hover:text-darkbrown transition-colors' }}">Inspirasi</a>
                    <a href="{{ route('pelanggan.vendors') }}" class="{{ request()->routeIs('pelanggan.vendors*') ? 'text-darkbrown border-b-2 border-brown pb-1' : 'hover:text-darkbrown transition-colors' }}">Vendor</a>

                    <!-- Dropdown Pesanan -->
                    <div class="relative nav-dropdown-container">
                        <button type="button" onclick="toggleNavDropdown('pesanan-dropdown-menu')" class="inline-flex items-center gap-1 focus:outline-none {{ $isPesananActive ? 'text-darkbrown border-b-2 border-brown pb-1' : 'hover:text-darkbrown transition-colors' }}">
                            <span>Pesanan</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="pesanan-dropdown-menu" class="nav-dropdown-menu hidden absolute left-0 mt-3 w-48 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.15)] border border-gray-100 py-2 z-50">
                            <a href="{{ route('pelanggan.konsultasi') }}" class="block px-4 py-2.5 text-sm {{ request()->routeIs('pelanggan.konsultasi*') ? 'bg-cream text-darkbrown font-semibold' : 'text-gray-600 hover:bg-cream hover:text-darkbrown' }} transition-colors">
                                Konsultasi
                            </a>
                            <a href="{{ route('pelanggan.pesanan') }}" class="block px-4 py-2.5 text-sm {{ request()->routeIs('pelanggan.pesanan*') || request()->routeIs('pelanggan.transaksi.*') ? 'bg-cream text-darkbrown font-semibold' : 'text-gray-600 hover:bg-cream hover:text-darkbrown' }} transition-colors">
                                Pesanan Saya
                            </a>
                            @auth
                                <a href="{{ route('pelanggan.riwayat') }}" class="block px-4 py-2.5 text-sm {{ request()->routeIs('pelanggan.riwayat') ? 'bg-cream text-darkbrown font-semibold' : 'text-gray-600 hover:bg-cream hover:text-darkbrown' }} transition-colors">
                                    Riwayat Pesanan
                                </a>
                            @endauth
                        </div>
                    </div>

                    <a href="{{ route('pelanggan.tentang') }}" class="{{ request()->routeIs('pelanggan.tentang') ? 'text-darkbrown border-b-2 border-brown pb-1' : 'hover:text-darkbrown transition-colors' }}">Tentang Kami</a>
                @elseif(Auth::user()->isVendor())
                    <a href="{{ route('vendor.dashboard') }}" class="hover:text-darkbrown transition-colors">Panel Vendor</a>
                    <a href="{{ route('vendor.onboarding') }}" class="hover:text-darkbrown transition-colors">Validasi Perusahaan</a>
                @elseif(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-darkbrown transition-colors">Panel Admin</a>
                    <a href="{{ route('admin.verification.index') }}" class="hover:text-darkbrown transition-colors">Validasi Vendor</a>
                @endif
            </nav>

            <!-- Profil / Auth Kanan -->
            <div class="flex items-center gap-3">
                @auth
                    @include('components.notification-bell')
                    <div class="relative" id="profile-dropdown-container">
                        <button onclick="toggleDropdown()" class="flex items-center gap-3 focus:outline-none group">
                            <div class="hidden md:block text-right">
                                <p class="text-sm font-semibold text-darkbrown leading-tight group-hover:text-brown transition-colors">
                                    {{ Auth::user()->couple_name ?? Auth::user()->name }}
                                </p>
                                <p class="text-[10px] text-muted uppercase tracking-wider">
                                    {{ Auth::user()->isVendor() ? 'Mitra Vendor' : (Auth::user()->isAdmin() ? 'Admin' : 'Pelanggan') }}
                                </p>
                            </div>
                            <div class="w-10 h-10 rounded-full bg-peach flex items-center justify-center text-brown font-bold text-sm border border-brown/20 shrink-0 group-hover:shadow-md transition-all">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                            <svg class="w-4 h-4 text-muted hidden md:block group-hover:text-darkbrown transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div id="profile-dropdown-menu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.15)] border border-gray-100 py-2 z-50">
                            <div class="px-4 py-3 border-b border-gray-50 mb-1">
                                <p class="text-xs text-muted">Masuk sebagai</p>
                                <p class="text-sm font-semibold text-darkbrown truncate">{{ Auth::user()->email }}</p>
                            </div>

                            <a href="{{ Auth::user()->isVendor() ? route('vendor.dashboard') : (Auth::user()->isAdmin() ? route('admin.dashboard') : route('home')) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-600 hover:bg-cream hover:text-darkbrown transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                Ke Dashboard
                            </a>
                            @if(Auth::user()->isPelanggan())
                                <a href="{{ route('pelanggan.riwayat') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-600 hover:bg-cream hover:text-darkbrown transition-colors">
                                    Riwayat Pesanan
                                </a>
                                <a href="{{ route('plans.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-600 hover:bg-cream hover:text-darkbrown transition-colors">
                                    Paket Berlangganan
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors text-left">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-darkbrown hover:text-brown">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-brown hover:bg-darkbrown text-white text-sm font-medium py-2 px-5 rounded-lg transition-all shadow-sm">Daftar</a>
                @endauth
                @if(!Auth::check() || Auth::user()->isPelanggan())
                    <button type="button" onclick="toggleMobileNav()" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg border border-brown/20 bg-white text-darkbrown" aria-label="Buka menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                @endif
            </div>
        </div>

        <!-- Menu Mobile (Pelanggan & Tamu) -->
        @if(!Auth::check() || Auth::user()->isPelanggan())
        <div id="mobile-nav-menu" class="hidden lg:hidden border-t border-brown/10 bg-white px-4 py-3 space-y-2 text-xs">
            <a href="{{ route('home') }}" class="block py-1.5 font-semibold text-darkbrown">Dashboard</a>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-muted mt-1">Paket</p>
                <div class="pl-3 space-y-1 mt-1">
                    <a href="{{ route('pelanggan.katalog') }}" class="block py-1 text-darkbrown">Katalog Paket</a>
                    <a href="{{ route('pelanggan.kalkulator') }}" class="block py-1 text-darkbrown">Kalkulator</a>
                    <a href="{{ route('pelanggan.pembanding') }}" class="block py-1 text-darkbrown">Pembanding</a>
                </div>
            </div>
            <a href="{{ route('pelanggan.inspirasi.index') }}" class="block py-1.5 font-semibold text-darkbrown">Inspirasi</a>
            <a href="{{ route('pelanggan.vendors') }}" class="block py-1.5 font-semibold text-darkbrown">Vendor</a>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-muted mt-1">Pesanan</p>
                <div class="pl-3 space-y-1 mt-1">
                    <a href="{{ route('pelanggan.konsultasi') }}" class="block py-1 text-darkbrown">Konsultasi</a>
                    <a href="{{ route('pelanggan.pesanan') }}" class="block py-1 text-darkbrown">Pesanan Saya</a>
                    @auth
                        <a href="{{ route('pelanggan.riwayat') }}" class="block py-1 text-darkbrown">Riwayat Pesanan</a>
                    @endauth
                </div>
            </div>
            <a href="{{ route('pelanggan.tentang') }}" class="block py-1.5 font-semibold text-darkbrown">Tentang Kami</a>
        </div>
        @endif
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-cream border-t border-brown/10 pt-16 pb-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <div class="md:col-span-2">
                    <div class="text-3xl font-serif font-semibold text-darkbrown mb-4">Sakura</div>
                    <p class="text-sm text-muted leading-relaxed max-w-sm">
                        Platform perencanaan pernikahan yang mempertemukan calon pengantin dengan vendor wedding organizer terverifikasi secara transparan.
                    </p>
                </div>
                <div>
                    <h4 class="text-xs font-bold tracking-wider text-darkbrown uppercase mb-4">Eksplorasi</h4>
                    <ul class="space-y-2 text-sm text-muted">
                        <li><a href="{{ route('pelanggan.katalog') }}" class="hover:text-brown">Katalog Paket</a></li>
                        <li><a href="{{ route('pelanggan.pembanding') }}" class="hover:text-brown">Pembanding Paket</a></li>
                        <li><a href="{{ route('pelanggan.kalkulator') }}" class="hover:text-brown">Kalkulator Anggaran</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-bold tracking-wider text-darkbrown uppercase mb-4">Dukungan</h4>
                    <ul class="space-y-2 text-sm text-muted">
                        <li><a href="{{ route('pelanggan.konsultasi') }}" class="hover:text-brown">Ajukan Konsultasi</a></li>
                        <li><a href="{{ route('pelanggan.tentang') }}" class="hover:text-brown">Tentang Kami</a></li>
                        <li><a href="{{ route('register.vendor') }}" class="hover:text-brown">Daftar Mitra Vendor</a></li>
                        <li>Senin - Sabtu, 09:00-18:00 WIB</li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-brown/10 flex flex-col md:flex-row justify-between items-center gap-4 text-[11px] text-muted">
                <p>&copy; {{ date('Y') }} SAKURA. Hak Cipta Dilindungi Undang-Undang.</p>
                <p>Semua vendor melewati proses validasi dokumen oleh admin.</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleDropdown() {
            const menu = document.getElementById('profile-dropdown-menu');
            document.querySelectorAll('.nav-dropdown-menu').forEach(el => el.classList.add('hidden'));
            if (menu) menu.classList.toggle('hidden');
        }

        function toggleNavDropdown(id) {
            const target = document.getElementById(id);
            const profileMenu = document.getElementById('profile-dropdown-menu');
            if (profileMenu) profileMenu.classList.add('hidden');
            document.querySelectorAll('.nav-dropdown-menu').forEach(el => {
                if (el.id !== id) el.classList.add('hidden');
            });
            if (target) target.classList.toggle('hidden');
        }

        function toggleMobileNav() {
            const mobile = document.getElementById('mobile-nav-menu');
            if (mobile) mobile.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            const container = document.getElementById('profile-dropdown-container');
            const menu = document.getElementById('profile-dropdown-menu');
            if (container && menu && !container.contains(e.target)) {
                menu.classList.add('hidden');
            }

            let clickedInsideNav = false;
            document.querySelectorAll('.nav-dropdown-container').forEach(c => {
                if (c.contains(e.target)) clickedInsideNav = true;
            });
            if (!clickedInsideNav) {
                document.querySelectorAll('.nav-dropdown-menu').forEach(el => el.classList.add('hidden'));
            }
        });
    </script>
</body>
</html>
