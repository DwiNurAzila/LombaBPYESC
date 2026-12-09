@extends(Auth::user()->isVendor() ? 'layouts.vendor' : 'layouts.public')

@section('title', 'Paket Berlangganan - Sakura')

@section('content')
<div class="max-w-5xl mx-auto px-4 lg:px-8 py-8 space-y-6">
    <div>
        <p class="text-xs font-bold uppercase text-brown">Monetisasi & Kuota</p>
        <h1 class="font-serif text-3xl text-darkbrown">Paket Berlangganan Sakura</h1>
        <p class="text-sm text-muted mt-1">
            Paket aktif Anda saat ini:
            <strong>{{ $activeSubscription ? $activeSubscription->plan->name : 'Gratis (Default)' }}</strong>
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($plans as $plan)
            <div class="bg-white rounded-2xl p-6 border {{ $activeSubscription?->plan_id === $plan->id ? 'border-brown ring-2 ring-brown/20' : 'border-gray-200' }} shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <h2 class="font-serif text-2xl text-darkbrown">{{ $plan->name }}</h2>
                    <p class="text-2xl font-bold text-brown mt-2">
                        {{ $plan->price === 0 ? 'Gratis' : 'Rp ' . number_format($plan->price, 0, ',', '.') . ' / bulan' }}
                    </p>
                    <p class="text-xs text-muted mt-2">{{ $plan->features_summary }}</p>
                </div>

                <form method="POST" action="{{ route('plans.subscribe', $plan) }}" enctype="multipart/form-data" class="space-y-2 pt-3 border-t border-gray-100">
                    @csrf
                    @if($plan->price > 0)
                        <label class="text-[11px] font-semibold text-darkbrown block">Upload Bukti Pembayaran Paket</label>
                        <input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-xs">
                    @endif
                    <button type="submit" class="w-full bg-brown hover:bg-darkbrown text-white text-xs font-semibold py-2.5 rounded-xl">
                        {{ $activeSubscription?->plan_id === $plan->id ? 'Paket Aktif' : 'Pilih Paket Ini' }}
                    </button>
                </form>
            </div>
        @empty
            <p class="text-sm text-muted">Belum ada paket langganan tersedia.</p>
        @endforelse
    </div>

    @if($subscriptions->isNotEmpty())
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <h3 class="font-serif text-lg text-darkbrown mb-3">Riwayat Langganan</h3>
            <div class="space-y-2 text-xs">
                @foreach($subscriptions as $sub)
                    <div class="flex justify-between py-2 border-b border-gray-100 last:border-0">
                        <span><strong>{{ $sub->plan->name }}</strong> ({{ $sub->created_at->format('d M Y') }})</span>
                        <span class="uppercase font-bold">{{ $sub->status }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
