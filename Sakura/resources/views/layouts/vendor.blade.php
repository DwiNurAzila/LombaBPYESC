<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Vendor - Sakura')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body class="bg-cream font-sans text-textdark min-h-screen flex">
@php
    $vendorProfile = Auth::user()->vendorProfile;
    $isVendorApproved = $vendorProfile?->isApproved() ?? false;
    $statusValue = $vendorProfile?->verification_status?->value ?? 'unverified';
@endphp

    <!-- Sidebar Desktop -->
    <aside class="hidden lg:flex flex-col w-64 bg-darkbrown text-white border-r border-brown/20 min-h-screen sticky top-0 h-screen">
        <div class="h-20 flex items-center px-6 border-b border-white/10">
            <div class="text-2xl font-serif font-semibold text-white">Sakura <span class="text-xs font-sans font-normal text-peach ml-1">Vendor</span></div>
        </div>

        <div class="p-4 flex-1 overflow-y-auto">
            <div class="bg-white/10 rounded-xl p-4 mb-6">
                <p class="text-xs text-white/60 mb-1">Perusahaan:</p>
                <p class="text-sm font-semibold text-white truncate">{{ $vendorProfile?->brand_name ?? Auth::user()->name }}</p>
                <p class="text-[11px] text-white/70 truncate mt-0.5">{{ Auth::user()->name }}</p>
                <span class="inline-block mt-2 text-[10px] px-2.5 py-0.5 rounded-full font-semibold uppercase tracking-wide
                    {{ $statusValue === 'approved' ? 'bg-green-400/20 text-green-200 border border-green-400/30' : ($statusValue === 'pending' ? 'bg-amber-400/20 text-amber-200 border border-amber-400/30' : ($statusValue === 'rejected' ? 'bg-red-400/20 text-red-200 border border-red-400/30' : 'bg-white/15 text-peach')) }}">
                    {{ $statusValue }}
                </span>
            </div>

            <nav class="space-y-1">
                <a href="{{ route('vendor.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('vendor.dashboard') ? 'bg-white/10 text-white font-medium' : 'text-white/70 hover:bg-white/5 hover:text-white' }} rounded-xl text-sm transition-colors">
                    Dashboard
                </a>

                <a href="{{ route('vendor.onboarding') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('vendor.onboarding') ? 'bg-white/10 text-white font-medium' : 'text-white/70 hover:bg-white/5 hover:text-white' }} rounded-xl text-sm transition-colors">
                    Validasi Perusahaan
                </a>

                @php
                    $lockedRoutes = [
                        ['route' => 'vendor.packages.index', 'match' => 'vendor.packages.*', 'label' => 'Kelola Paket'],
                        ['route' => 'vendor.calendar.index', 'match' => 'vendor.calendar.*', 'label' => 'Kalender Ketersediaan'],
                        ['route' => 'vendor.consultations.index', 'match' => 'vendor.consultations.*', 'label' => 'Konsultasi & Chat'],
                        ['route' => 'vendor.transactions.index', 'match' => 'vendor.transactions.*', 'label' => 'Transaksi & Rincian'],
                        ['route' => 'vendor.schedules.index', 'match' => 'vendor.schedules.*', 'label' => 'Jadwal Pesanan'],
                        ['route' => 'vendor.reviews.index', 'match' => 'vendor.reviews.*', 'label' => 'Review Pelanggan'],
                    ];
                @endphp

                @foreach($lockedRoutes as $item)
                    @if($isVendorApproved)
                        <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs($item['match']) ? 'bg-white/10 text-white font-medium' : 'text-white/70 hover:bg-white/5 hover:text-white' }} rounded-xl text-sm transition-colors">
                            {{ $item['label'] }}
                        </a>
                    @else
                        <a href="{{ route($item['route']) }}" class="flex items-center justify-between gap-2 px-4 py-2.5 text-white/40 hover:bg-white/5 rounded-xl text-sm transition-colors">
                            <span>{{ $item['label'] }}</span>
                            <span class="text-[10px] bg-white/10 px-2 py-0.5 rounded">Terkunci</span>
                        </a>
                    @endif
                @endforeach
            </nav>
        </div>

        <div class="p-4 border-t border-white/10 space-y-2">
            <a href="{{ route('notifications.index') }}" class="flex items-center justify-between px-4 py-2 text-white/80 hover:bg-white/5 rounded-xl text-xs">
                <span>Notifikasi</span>
                @if(Auth::user()->unreadNotificationsCount() > 0)
                    <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ Auth::user()->unreadNotificationsCount() }}</span>
                @endif
            </a>
            <a href="{{ route('plans.index') }}" class="block px-4 py-2 text-white/80 hover:bg-white/5 rounded-xl text-xs">Paket Langganan</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 w-full text-red-300 hover:bg-red-500/20 rounded-xl text-sm font-medium transition-colors">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="lg:hidden bg-darkbrown text-white px-4 py-3 sticky top-0 z-50">
            <div class="flex items-center justify-between">
                <div class="text-lg font-serif font-semibold">Sakura Vendor</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-300 text-xs font-medium">Keluar</button>
                </form>
            </div>
            <div class="flex flex-wrap gap-2 mt-2 text-xs text-white/80">
                <a href="{{ route('vendor.dashboard') }}" class="underline">Dashboard</a>
                <a href="{{ route('vendor.onboarding') }}" class="underline">Validasi</a>
                @if($isVendorApproved)
                    <a href="{{ route('vendor.packages.index') }}" class="underline">Paket</a>
                    <a href="{{ route('vendor.calendar.index') }}" class="underline">Kalender</a>
                    <a href="{{ route('vendor.consultations.index') }}" class="underline">Konsultasi</a>
                    <a href="{{ route('vendor.transactions.index') }}" class="underline">Transaksi</a>
                    <a href="{{ route('vendor.schedules.index') }}" class="underline">Jadwal</a>
                    <a href="{{ route('vendor.reviews.index') }}" class="underline">Review</a>
                @endif
                <a href="{{ route('notifications.index') }}" class="underline">Notifikasi ({{ Auth::user()->unreadNotificationsCount() }})</a>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8 w-full max-w-7xl mx-auto">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
