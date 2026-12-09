<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Vendor - Sakura')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logos/logo-sakura.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        @media (min-width: 1024px) {
            #vendor-sidebar.is-collapsed { width: 5rem; }
            #vendor-sidebar.is-collapsed .sidebar-label,
            #vendor-sidebar.is-collapsed .sidebar-section-label,
            #vendor-sidebar.is-collapsed .sidebar-badge,
            #vendor-sidebar.is-collapsed .sidebar-company-meta,
            #vendor-sidebar.is-collapsed .sidebar-brand-text,
            #vendor-sidebar.is-collapsed .sidebar-warning-box { display: none; }
            #vendor-sidebar.is-collapsed .sidebar-link { justify-content: center; padding-left: 0.75rem; padding-right: 0.75rem; }
            #vendor-sidebar.is-collapsed .sidebar-company-row { justify-content: center; }
        }
    </style>
</head>
<body class="bg-cream font-sans text-textdark min-h-screen flex">
@php
    $vendorProfile = Auth::user()->freshVendorProfile();
    $isVendorApproved = $vendorProfile?->isApproved() ?? false;
    $statusValue = $vendorProfile?->verification_status?->value ?? 'unverified';
    $pendingConsultationsCount = $vendorProfile ? $vendorProfile->pendingConsultationsCount() : 0;
    $pendingPaymentsCount = $vendorProfile ? $vendorProfile->pendingPaymentsCount() : 0;

    $statusDotClass = match ($statusValue) {
        'approved' => 'bg-emerald-400',
        'pending' => 'bg-amber-400',
        'rejected' => 'bg-rose-400',
        default => 'bg-stone-300',
    };
    $statusPillClass = match ($statusValue) {
        'approved' => 'bg-emerald-100 text-emerald-800',
        'pending' => 'bg-amber-100 text-amber-800',
        'rejected' => 'bg-rose-100 text-rose-800',
        default => 'bg-stone-100 text-stone-700',
    };
@endphp

    <!-- Backdrop Mobile Drawer -->
    <div id="vendor-sidebar-backdrop" onclick="closeVendorDrawer()" class="fixed inset-0 z-40 bg-black/50 hidden lg:hidden" aria-hidden="true"></div>

    <!-- Sidebar (100vh, flex column; hanya area menu yang scroll bila layar pendek) -->
    <aside id="vendor-sidebar" class="fixed inset-y-0 left-0 z-50 lg:sticky lg:top-0 h-screen w-64 bg-darkbrown text-white border-r border-brown/20 flex flex-col transform -translate-x-full lg:translate-x-0 transition-all duration-200 shrink-0">

        <!-- Brand Header -->
        <div class="h-16 flex items-center justify-between px-4 border-b border-white/10 shrink-0">
            <a href="{{ route('vendor.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <img src="{{ asset('images/logos/logo-sakura.jpeg') }}" alt="Logo Sakura" class="w-8 h-8 rounded-lg object-cover bg-[#FDF8F0] shrink-0">
                <span class="sidebar-brand-text text-xl font-serif font-semibold text-white truncate">Sakura <span class="text-[11px] font-sans font-normal text-[#f4a6b7]">Vendor</span></span>
            </a>
            <button type="button" onclick="closeVendorDrawer()" class="lg:hidden text-white/80 hover:text-white p-1" aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Kartu Perusahaan Ringkas 1 Baris -->
        <div class="px-3 pt-3 pb-2 shrink-0">
            <div class="sidebar-company-row flex items-center gap-2.5 bg-white/10 rounded-xl px-3 py-2 border border-white/10" title="{{ $vendorProfile?->brand_name ?? Auth::user()->name }} ({{ strtoupper($statusValue) }})">
                @if($vendorProfile?->logo_path)
                    <img src="{{ Storage::url($vendorProfile->logo_path) }}" alt="Logo Perusahaan" class="w-6 h-6 rounded-md object-cover shrink-0 bg-white">
                @else
                    <div class="w-6 h-6 rounded-md bg-peach text-darkbrown text-[11px] font-bold flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($vendorProfile?->brand_name ?? Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
                <span class="sidebar-company-meta text-xs font-medium text-white truncate flex-1">{{ $vendorProfile?->brand_name ?? Auth::user()->name }}</span>
                <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $statusDotClass }}" title="Status: {{ ucfirst($statusValue) }}"></span>
            </div>
        </div>

        <!-- Area Menu (maksimal 6 item harian untuk vendor approved; hanya area ini yang scroll) -->
        <nav class="flex-1 overflow-y-auto px-2.5 py-1 space-y-0.5">
            @if(!$isVendorApproved)
                <div class="sidebar-warning-box mx-1 mb-2 rounded-xl bg-amber-500/20 border border-amber-300/40 px-3 py-2 text-[11px] text-amber-100 leading-snug">
                    Lengkapi validasi perusahaan untuk membuka menu Kelola Paket.
                </div>
                @php $valActive = request()->routeIs('vendor.onboarding'); @endphp
                <a href="{{ route('vendor.onboarding') }}" title="Validasi Perusahaan" onclick="closeVendorDrawer()"
                   class="sidebar-link flex items-center justify-between gap-3 min-h-[42px] px-4 py-2.5 rounded-r-xl text-sm transition-colors border-l-[3px] {{ $valActive ? 'bg-white/15 text-white font-medium border-[#f4a6b7]' : 'text-[#F5ECE4] hover:bg-white/10 hover:text-white border-transparent' }}">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span class="sidebar-label truncate">Validasi Perusahaan</span>
                    </span>
                    <span class="sidebar-badge text-[10px] font-semibold uppercase px-1.5 py-0.5 rounded bg-amber-400/25 text-amber-100">{{ $statusValue }}</span>
                </a>
            @endif

            <!-- Seksi: UTAMA -->
            <p class="sidebar-section-label px-4 pt-2 pb-0.5 text-[10px] font-semibold tracking-wider uppercase text-white/60">Utama</p>
            @php $dashActive = request()->routeIs('vendor.dashboard'); @endphp
            <a href="{{ route('vendor.dashboard') }}" title="Dashboard" onclick="closeVendorDrawer()"
               class="sidebar-link flex items-center gap-3 min-h-[42px] px-4 py-2.5 rounded-r-xl text-sm transition-colors border-l-[3px] {{ $dashActive ? 'bg-white/15 text-white font-medium border-[#f4a6b7]' : 'text-[#F5ECE4] hover:bg-white/10 hover:text-white border-transparent' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="sidebar-label truncate">Dashboard</span>
            </a>

            <!-- Seksi: KATALOG -->
            <p class="sidebar-section-label px-4 pt-2 pb-0.5 text-[10px] font-semibold tracking-wider uppercase text-white/60">Katalog</p>
            @php $pkgActive = request()->routeIs('vendor.packages.*', 'vendor.portfolios.*'); @endphp
            <a href="{{ route('vendor.packages.index') }}" title="Kelola Paket" onclick="closeVendorDrawer()"
               class="sidebar-link flex items-center justify-between gap-3 min-h-[42px] px-4 py-2.5 rounded-r-xl text-sm transition-colors border-l-[3px] {{ $pkgActive ? 'bg-white/15 text-white font-medium border-[#f4a6b7]' : ($isVendorApproved ? 'text-[#F5ECE4] hover:bg-white/10 hover:text-white border-transparent' : 'text-[#F5ECE4]/70 hover:bg-white/5 border-transparent') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span class="sidebar-label truncate">Kelola Paket</span>
                </span>
                @if(!$isVendorApproved)
                    <span class="sidebar-badge text-[10px] px-1.5 py-0.5 rounded bg-white/15 text-[#F5ECE4]">Terkunci</span>
                @endif
            </a>

            <!-- Seksi: PESANAN -->
            <p class="sidebar-section-label px-4 pt-2 pb-0.5 text-[10px] font-semibold tracking-wider uppercase text-white/60">Pesanan</p>
            @php
                $consultActive = request()->routeIs('vendor.consultations.*');
                $trxActive = request()->routeIs('vendor.transactions.*');
                $jadwalActive = request()->routeIs('vendor.schedules.*') || request()->routeIs('vendor.calendar.*');
            @endphp

            <a href="{{ route('vendor.consultations.index') }}" title="Konsultasi & Chat" onclick="closeVendorDrawer()"
               class="sidebar-link flex items-center justify-between gap-3 min-h-[42px] px-4 py-2.5 rounded-r-xl text-sm transition-colors border-l-[3px] {{ $consultActive ? 'bg-white/15 text-white font-medium border-[#f4a6b7]' : ($isVendorApproved ? 'text-[#F5ECE4] hover:bg-white/10 hover:text-white border-transparent' : 'text-[#F5ECE4]/70 hover:bg-white/5 border-transparent') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    <span class="sidebar-label truncate">Konsultasi &amp; Chat</span>
                </span>
                @if(!$isVendorApproved)
                    <span class="sidebar-badge text-[10px] px-1.5 py-0.5 rounded bg-white/15 text-[#F5ECE4]">Terkunci</span>
                @elseif($pendingConsultationsCount > 0)
                    <span class="sidebar-badge text-[11px] font-bold px-2 py-0.5 rounded-full bg-[#f4a6b7] text-[#3A2E25]">{{ $pendingConsultationsCount }}</span>
                @endif
            </a>

            <a href="{{ route('vendor.transactions.index') }}" title="Transaksi" onclick="closeVendorDrawer()"
               class="sidebar-link flex items-center justify-between gap-3 min-h-[42px] px-4 py-2.5 rounded-r-xl text-sm transition-colors border-l-[3px] {{ $trxActive ? 'bg-white/15 text-white font-medium border-[#f4a6b7]' : ($isVendorApproved ? 'text-[#F5ECE4] hover:bg-white/10 hover:text-white border-transparent' : 'text-[#F5ECE4]/70 hover:bg-white/5 border-transparent') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                    <span class="sidebar-label truncate">Transaksi</span>
                </span>
                @if(!$isVendorApproved)
                    <span class="sidebar-badge text-[10px] px-1.5 py-0.5 rounded bg-white/15 text-[#F5ECE4]">Terkunci</span>
                @elseif($pendingPaymentsCount > 0)
                    <span class="sidebar-badge text-[11px] font-bold px-2 py-0.5 rounded-full bg-[#f4a6b7] text-[#3A2E25]">{{ $pendingPaymentsCount }}</span>
                @endif
            </a>

            <a href="{{ route('vendor.schedules.index') }}" title="Jadwal" onclick="closeVendorDrawer()"
               class="sidebar-link flex items-center justify-between gap-3 min-h-[42px] px-4 py-2.5 rounded-r-xl text-sm transition-colors border-l-[3px] {{ $jadwalActive ? 'bg-white/15 text-white font-medium border-[#f4a6b7]' : ($isVendorApproved ? 'text-[#F5ECE4] hover:bg-white/10 hover:text-white border-transparent' : 'text-[#F5ECE4]/70 hover:bg-white/5 border-transparent') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="sidebar-label truncate">Jadwal</span>
                </span>
                @if(!$isVendorApproved)
                    <span class="sidebar-badge text-[10px] px-1.5 py-0.5 rounded bg-white/15 text-[#F5ECE4]">Terkunci</span>
                @endif
            </a>

            <!-- Seksi: REPUTASI -->
            <p class="sidebar-section-label px-4 pt-2 pb-0.5 text-[10px] font-semibold tracking-wider uppercase text-white/60">Reputasi</p>
            @php $revActive = request()->routeIs('vendor.reviews.*'); @endphp
            <a href="{{ route('vendor.reviews.index') }}" title="Review" onclick="closeVendorDrawer()"
               class="sidebar-link flex items-center justify-between gap-3 min-h-[42px] px-4 py-2.5 rounded-r-xl text-sm transition-colors border-l-[3px] {{ $revActive ? 'bg-white/15 text-white font-medium border-[#f4a6b7]' : ($isVendorApproved ? 'text-[#F5ECE4] hover:bg-white/10 hover:text-white border-transparent' : 'text-[#F5ECE4]/70 hover:bg-white/5 border-transparent') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    <span class="sidebar-label truncate">Review</span>
                </span>
                @if(!$isVendorApproved)
                    <span class="sidebar-badge text-[10px] px-1.5 py-0.5 rounded bg-white/15 text-[#F5ECE4]">Terkunci</span>
                @endif
            </a>
        </nav>

        <!-- Footer Sidebar Desktop: Tombol Ciutkan ke Mode Ikon -->
        <div class="hidden lg:flex p-3 border-t border-white/10 shrink-0">
            <button type="button" onclick="toggleCollapseSidebar()" title="Ciutkan / Perluas Sidebar"
                    class="sidebar-link w-full flex items-center gap-3 px-3 py-2 rounded-xl text-xs text-[#F5ECE4] hover:bg-white/10 hover:text-white transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
                <span class="sidebar-label truncate">Ciutkan Menu</span>
            </button>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Header Atas (Desktop & Mobile) -->
        <header class="h-16 bg-white border-b border-brown/10 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-30 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <!-- Tombol Hamburger Mobile -->
                <button type="button" onclick="openVendorDrawer()" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg border border-brown/20 bg-cream text-darkbrown" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wider text-muted hidden sm:block">Portal Mitra Vendor</p>
                    <p class="text-sm font-serif font-semibold text-darkbrown truncate sm:hidden">{{ $vendorProfile?->brand_name ?? 'Sakura Vendor' }}</p>
                </div>
            </div>

            <!-- Notifikasi & Dropdown Profil Kanan -->
            <div class="flex items-center gap-3">
                @include('components.notification-bell')

                <div class="relative" id="vendor-profile-dropdown-container">
                    <button type="button" onclick="toggleVendorProfileDropdown()" class="flex items-center gap-2.5 focus:outline-none group rounded-xl px-2 py-1 hover:bg-cream transition-colors">
                        <div class="hidden md:block text-right">
                            <p class="text-sm font-semibold text-darkbrown leading-tight truncate max-w-[180px]">
                                {{ $vendorProfile?->brand_name ?? Auth::user()->name }}
                            </p>
                            <p class="text-[10px] text-muted uppercase tracking-wider">
                                {{ Auth::user()->name }}
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-peach flex items-center justify-center text-brown font-bold text-xs border border-brown/20 shrink-0">
                            {{ strtoupper(substr($vendorProfile?->brand_name ?? Auth::user()->name, 0, 2)) }}
                        </div>
                        <svg class="w-4 h-4 text-muted group-hover:text-darkbrown transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div id="vendor-profile-dropdown-menu" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.15)] border border-gray-100 py-2 z-50">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-semibold text-darkbrown truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-muted truncate">{{ Auth::user()->email }}</p>
                            <div class="mt-2 flex items-center justify-between gap-2">
                                <span class="text-[10px] text-muted uppercase">{{ Auth::user()->position ?? 'Mitra WO' }}</span>
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $statusPillClass }}">
                                    {{ $statusValue }}
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('vendor.onboarding') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-cream hover:text-darkbrown transition-colors">
                            <svg class="w-4 h-4 text-brown shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Profil &amp; Dokumen Perusahaan
                        </a>

                        <a href="{{ route('plans.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-cream hover:text-darkbrown transition-colors">
                            <svg class="w-4 h-4 text-brown shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                            Paket Langganan
                        </a>

                        <div class="my-1 border-t border-gray-100"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors text-left font-medium">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8 w-full max-w-7xl mx-auto">
            @yield('content')
        </main>
    </div>

    <script>
        function openVendorDrawer() {
            const sidebar = document.getElementById('vendor-sidebar');
            const backdrop = document.getElementById('vendor-sidebar-backdrop');
            if (sidebar) sidebar.classList.remove('-translate-x-full');
            if (backdrop) backdrop.classList.remove('hidden');
        }

        function closeVendorDrawer() {
            const sidebar = document.getElementById('vendor-sidebar');
            const backdrop = document.getElementById('vendor-sidebar-backdrop');
            if (sidebar) sidebar.classList.add('-translate-x-full');
            if (backdrop) backdrop.classList.add('hidden');
        }

        function toggleCollapseSidebar() {
            const sidebar = document.getElementById('vendor-sidebar');
            if (!sidebar) return;
            sidebar.classList.toggle('is-collapsed');
            try {
                localStorage.setItem('vendor_sidebar_collapsed', sidebar.classList.contains('is-collapsed') ? '1' : '0');
            } catch (e) {}
        }

        function toggleVendorProfileDropdown() {
            const menu = document.getElementById('vendor-profile-dropdown-menu');
            if (menu) menu.classList.toggle('hidden');
        }

        document.addEventListener('DOMContentLoaded', function() {
            try {
                if (localStorage.getItem('vendor_sidebar_collapsed') === '1') {
                    const sidebar = document.getElementById('vendor-sidebar');
                    if (sidebar) sidebar.classList.add('is-collapsed');
                }
            } catch (e) {}
        });

        window.addEventListener('click', function(e) {
            const container = document.getElementById('vendor-profile-dropdown-container');
            const menu = document.getElementById('vendor-profile-dropdown-menu');
            if (container && menu && !container.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
