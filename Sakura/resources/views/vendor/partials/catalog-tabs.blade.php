<div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-brown/15">
    <div class="flex items-center gap-2">
        @php
            $isPaketTab = request()->routeIs('vendor.packages.*');
            $isPortofolioTab = request()->routeIs('vendor.portfolios.*');
        @endphp
        <a href="{{ route('vendor.packages.index') }}"
           class="px-5 py-2.5 text-sm font-medium rounded-t-xl border-b-2 transition-colors {{ $isPaketTab ? 'border-[#f4a6b7] bg-white text-darkbrown font-semibold shadow-xs' : 'border-transparent text-muted hover:text-darkbrown hover:bg-white/60' }}">
            Paket Layanan
        </a>
        <a href="{{ route('vendor.portfolios.index') }}"
           class="px-5 py-2.5 text-sm font-medium rounded-t-xl border-b-2 transition-colors {{ $isPortofolioTab ? 'border-[#f4a6b7] bg-white text-darkbrown font-semibold shadow-xs' : 'border-transparent text-muted hover:text-darkbrown hover:bg-white/60' }}">
            Portofolio
        </a>
    </div>
</div>
