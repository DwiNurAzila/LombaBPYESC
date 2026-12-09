<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin - Sakura')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans text-gray-800 min-h-screen flex">

    <!-- Sidebar Desktop (Kiri) -->
    <aside class="hidden lg:flex flex-col w-64 bg-slate-900 text-white min-h-screen sticky top-0 h-screen">
        <div class="h-20 flex items-center px-6 border-b border-slate-800">
            <div class="text-xl font-semibold tracking-widest uppercase">Sakura Admin</div>
        </div>

        <div class="p-4 flex-1 overflow-y-auto">
            <nav class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Overview
                </a>

                <a href="{{ route('admin.verification.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.verification.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Validasi Vendor
                </a>

                <a href="{{ route('admin.documents.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.documents.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Dokumen Wajib
                </a>

                <a href="{{ route('admin.packages.index') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('admin.packages.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Moderasi & Takedown
                </a>

                <a href="{{ route('admin.inspirations.index') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('admin.inspirations.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Inspirasi
                </a>

                <a href="{{ route('admin.reviews.reports') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('admin.reviews.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Laporan Review
                </a>

                <a href="{{ route('admin.disputes.index') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('admin.disputes.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Sengketa
                </a>

                <a href="{{ route('admin.transactions.index') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('admin.transactions.index') || request()->routeIs('admin.transactions.show') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Monitoring Transaksi
                </a>

                <a href="{{ route('admin.transactions.history') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('admin.transactions.history') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Riwayat Transaksi
                </a>

                <a href="{{ route('admin.subscriptions.index') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('admin.subscriptions.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Langganan & Paket
                </a>

                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('admin.users.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Manajemen Pengguna
                </a>

                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('admin.settings.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Pengaturan Sistem
                </a>

                <a href="{{ route('admin.audit-logs.index') }}" class="flex items-center gap-3 px-4 py-2.5 {{ request()->routeIs('admin.audit-logs.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Audit Log
                </a>

                <a href="{{ route('admin.maintenance.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.maintenance.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-lg text-sm transition-colors">
                    Maintenance
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 w-full text-red-400 hover:bg-slate-800 rounded-lg text-sm font-medium transition-colors">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 sticky top-0 z-50 shadow-sm">
            <div class="text-lg font-semibold text-gray-800">Admin Panel</div>
            <div class="flex items-center gap-4">
                @include('components.notification-bell')
                <span class="text-sm font-medium text-gray-500">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                    @csrf
                    <button type="submit" class="text-xs text-red-600 font-semibold">Logout</button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-8 w-full max-w-7xl mx-auto">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
