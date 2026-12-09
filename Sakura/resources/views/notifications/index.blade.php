@php
    $layout = Auth::user()->isAdmin() ? 'layouts.admin' : (Auth::user()->isVendor() ? 'layouts.vendor' : 'layouts.public');
@endphp
@extends($layout)

@section('title', 'Notifikasi - Sakura')

@section('content')
<div class="max-w-4xl mx-auto px-4 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif text-3xl text-darkbrown">Notifikasi</h1>
            <p class="text-sm text-muted mt-1">Pemberitahuan aktivitas terbaru akun Anda.</p>
        </div>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="bg-white border border-gray-200 hover:bg-cream text-darkbrown text-xs font-semibold px-4 py-2 rounded-xl">
                Tandai Semua Dibaca
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif

    <div class="space-y-3">
        @forelse($notifications as $notif)
            <div class="rounded-2xl p-4 border flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $notif->read_at ? 'bg-white border-gray-100' : 'bg-cream border-peach shadow-sm' }}">
                <div>
                    <div class="flex items-center gap-2">
                        @if(!$notif->read_at)
                            <span class="w-2 h-2 rounded-full bg-brown"></span>
                        @endif
                        <h2 class="text-sm font-bold text-darkbrown">{{ $notif->title }}</h2>
                        <span class="text-[11px] text-muted">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-xs text-muted mt-1">{{ $notif->message }}</p>
                </div>
                <form method="POST" action="{{ route('notifications.read', $notif) }}">
                    @csrf
                    <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-xs font-medium px-4 py-2 rounded-xl whitespace-nowrap">
                        {{ $notif->link ? 'Buka' : 'Tandai Dibaca' }}
                    </button>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-2xl p-10 text-center border border-dashed border-gray-200">
                <p class="text-sm text-muted">Belum ada notifikasi.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
