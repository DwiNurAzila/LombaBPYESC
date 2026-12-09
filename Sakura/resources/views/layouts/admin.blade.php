<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin - Sakura')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logos/logo-sakura.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 font-sans antialiased">
@php
    $sidebarItems = \App\Services\AdminBadgeService::sidebarItems();
    $adminUser = auth()->user();
    $adminInitials = strtoupper(mb_substr($adminUser->name ?? 'A', 0, 2));
@endphp

<div class="h-screen flex overflow-hidden">
    <!-- Mobile Drawer Backdrop -->
    <div id="admin-sidebar-backdrop"
         class="fixed inset-0 z-30 bg-slate-950/60 backdrop-blur-[1px] hidden lg:hidden"
         aria-hidden="true"></div>

    <!-- Sidebar -->
    <aside id="admin-sidebar"
           class="fixed inset-y-0 left-0 z-40 w-64 h-screen bg-slate-900 text-slate-100 flex flex-col shrink-0 transition-all duration-200 -translate-x-full lg:translate-x-0 lg:static">
        <!-- Compact Single-Line Brand Header -->
        <div class="h-16 px-4 flex items-center justify-between gap-2 border-b border-slate-800 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <img src="{{ asset('images/logos/logo-sakura.jpeg') }}"
                     alt="Sakura Admin"
                     class="w-8 h-8 rounded-lg object-cover shrink-0 border border-slate-700">
                <span class="admin-sidebar-label text-sm font-bold tracking-wider uppercase text-white whitespace-nowrap truncate">
                    SAKURA ADMIN
                </span>
            </a>

            <button type="button"
                    id="admin-sidebar-collapse-btn"
                    class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded-md text-slate-300 hover:text-white hover:bg-white/10 transition-colors shrink-0"
                    title="Ciutkan / Perluas Sidebar"
                    aria-label="Ciutkan Sidebar">
                <svg id="admin-collapse-icon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>
        </div>

        <!-- Menu Links (Scrollable only if viewport is very short) -->
        <nav class="flex-1 overflow-y-auto px-3 py-3 space-y-1" aria-label="Navigasi Admin">
            @foreach($sidebarItems as $item)
                @php
                    $isActive = false;
                    foreach ($item['match'] as $pattern) {
                        if (request()->routeIs($pattern)) {
                            $isActive = true;
                            break;
                        }
                    }
                    $badgeCount = (int) ($item['badge'] ?? 0);
                @endphp

                <a href="{{ route($item['route']) }}"
                   title="{{ $item['label'] }}"
                   data-admin-nav-link
                   class="admin-nav-link min-h-[42px] px-4 py-2.5 flex items-center justify-between gap-3 rounded-lg text-sm transition-colors {{ $isActive ? 'bg-white/15 text-white font-medium border-l-[3px] border-[#f4a6b7]' : 'text-slate-200 hover:bg-white/10 hover:text-white border-l-[3px] border-transparent' }}">
                    <span class="flex items-center gap-3 min-w-0">
                        @switch($item['icon'])
                            @case('overview')
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                                </svg>
                                @break
                            @case('verification')
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                @break
                            @case('transactions')
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                                @break
                            @case('moderation')
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                                </svg>
                                @break
                            @case('inspirations')
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                @break
                            @case('users')
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                @break
                            @default
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                        @endswitch
                        <span class="admin-sidebar-label truncate">{{ $item['label'] }}</span>
                    </span>

                    @if($badgeCount > 0)
                        <span class="admin-sidebar-badge shrink-0 inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-[#f4a6b7] text-slate-950 text-[11px] font-bold leading-none">
                            {{ $badgeCount > 99 ? '99+' : $badgeCount }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden">
        <!-- Top Header -->
        <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 shrink-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                        id="admin-mobile-menu-btn"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 transition-colors"
                        aria-label="Buka Menu Navigasi"
                        aria-controls="admin-sidebar"
                        aria-expanded="false">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <span class="text-sm font-semibold text-slate-700 truncate">Panel Administrasi Sakura</span>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                @include('components.notification-bell')

                <!-- Profile Dropdown -->
                <div class="relative" id="admin-profile-dropdown">
                    <button type="button"
                            id="admin-profile-btn"
                            class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-full border border-slate-200 hover:bg-slate-50 transition-colors"
                            aria-haspopup="true"
                            aria-expanded="false">
                        <span class="w-8 h-8 rounded-full bg-slate-900 text-white text-xs font-bold flex items-center justify-center shrink-0">
                            {{ $adminInitials }}
                        </span>
                        <span class="hidden sm:flex flex-col items-start text-left max-w-[160px]">
                            <span class="text-xs font-semibold text-slate-800 truncate w-full">{{ $adminUser->name ?? 'Admin Sakura' }}</span>
                            <span class="text-[11px] text-slate-500 truncate w-full">{{ $adminUser->email ?? '' }}</span>
                        </span>
                        <svg class="w-4 h-4 text-slate-500 hidden sm:block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div id="admin-profile-menu"
                         class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-lg border border-slate-200 py-2 z-30">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $adminUser->name ?? 'Admin Sakura' }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $adminUser->email ?? '' }}</p>
                            <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider rounded bg-slate-100 text-slate-700">
                                Administrator
                            </span>
                        </div>
                        <div class="px-2 pt-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2 px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50 rounded-lg transition-colors text-left">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var sidebar = document.getElementById('admin-sidebar');
    var backdrop = document.getElementById('admin-sidebar-backdrop');
    var mobileBtn = document.getElementById('admin-mobile-menu-btn');
    var collapseBtn = document.getElementById('admin-sidebar-collapse-btn');
    var collapseIcon = document.getElementById('admin-collapse-icon');
    var profileWrapper = document.getElementById('admin-profile-dropdown');
    var profileBtn = document.getElementById('admin-profile-btn');
    var profileMenu = document.getElementById('admin-profile-menu');

    function openMobileDrawer() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'true');
    }

    function closeMobileDrawer() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'false');
    }

    if (mobileBtn) {
        mobileBtn.addEventListener('click', function () {
            if (sidebar.classList.contains('-translate-x-full')) {
                openMobileDrawer();
            } else {
                closeMobileDrawer();
            }
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeMobileDrawer);
    }

    document.querySelectorAll('[data-admin-nav-link]').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth < 1024) {
                closeMobileDrawer();
            }
        });
    });

    function applyCollapsedState(collapsed) {
        if (!sidebar) return;
        var labels = sidebar.querySelectorAll('.admin-sidebar-label');
        var badges = sidebar.querySelectorAll('.admin-sidebar-badge');
        var links = sidebar.querySelectorAll('.admin-nav-link');

        if (collapsed) {
            sidebar.classList.remove('w-64');
            sidebar.classList.add('w-[72px]');
            labels.forEach(function (el) { el.classList.add('hidden'); });
            badges.forEach(function (el) { el.classList.add('hidden'); });
            links.forEach(function (el) {
                el.classList.remove('px-4', 'justify-between');
                el.classList.add('px-3', 'justify-center');
            });
            if (collapseIcon) collapseIcon.classList.add('rotate-180');
        } else {
            sidebar.classList.remove('w-[72px]');
            sidebar.classList.add('w-64');
            labels.forEach(function (el) { el.classList.remove('hidden'); });
            badges.forEach(function (el) { el.classList.remove('hidden'); });
            links.forEach(function (el) {
                el.classList.remove('px-3', 'justify-center');
                el.classList.add('px-4', 'justify-between');
            });
            if (collapseIcon) collapseIcon.classList.remove('rotate-180');
        }
    }

    if (collapseBtn) {
        var savedCollapsed = localStorage.getItem('sakura_admin_sidebar_collapsed') === '1';
        if (savedCollapsed && window.innerWidth >= 1024) {
            applyCollapsedState(true);
        }

        collapseBtn.addEventListener('click', function () {
            var isCurrentlyCollapsed = sidebar.classList.contains('w-[72px]');
            var nextState = !isCurrentlyCollapsed;
            applyCollapsedState(nextState);
            localStorage.setItem('sakura_admin_sidebar_collapsed', nextState ? '1' : '0');
        });
    }

    if (profileBtn && profileMenu) {
        profileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            var isHidden = profileMenu.classList.contains('hidden');
            profileMenu.classList.toggle('hidden', !isHidden);
            profileBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        });

        document.addEventListener('click', function (e) {
            if (profileWrapper && !profileWrapper.contains(e.target)) {
                profileMenu.classList.add('hidden');
                profileBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }
});
</script>

@stack('scripts')
</body>
</html>
