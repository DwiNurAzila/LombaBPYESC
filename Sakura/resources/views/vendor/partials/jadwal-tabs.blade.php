<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl text-darkbrown">Jadwal</h1>
            <p class="text-sm text-muted mt-1">Kelola jadwal pesanan terkonfirmasi dan ketersediaan tanggal perusahaan Anda.</p>
        </div>
    </div>

    <div class="mt-5 flex items-center gap-2 border-b border-brown/15">
        <a href="{{ route('vendor.schedules.index') }}"
           class="px-5 py-2.5 text-sm font-medium rounded-t-xl border-b-2 transition-colors {{ request()->routeIs('vendor.schedules.*') ? 'border-brown text-darkbrown bg-white' : 'border-transparent text-muted hover:text-darkbrown' }}">
            Pesanan
        </a>
        <a href="{{ route('vendor.calendar.index') }}"
           class="px-5 py-2.5 text-sm font-medium rounded-t-xl border-b-2 transition-colors {{ request()->routeIs('vendor.calendar.*') ? 'border-brown text-darkbrown bg-white' : 'border-transparent text-muted hover:text-darkbrown' }}">
            Ketersediaan
        </a>
    </div>
</div>
