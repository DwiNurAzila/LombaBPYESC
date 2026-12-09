@extends('layouts.vendor')

@section('title', 'Review Pelanggan - Sakura Vendor')

@section('content')
    <div class="mb-6">
        <h1 class="font-serif text-3xl text-darkbrown">Review Pelanggan</h1>
        <p class="text-sm text-muted mt-1">Lihat ulasan dari pelanggan dan kirim satu balasan resmi per ulasan.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('error') }}</div>
    @endif

    <div class="space-y-4">
        @forelse($reviews as $review)
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm space-y-3">
                <div class="flex justify-between items-center">
                    <div>
                        <strong class="text-darkbrown">{{ $review->user->name }}</strong>
                        <span class="text-xs text-muted ml-2">({{ $review->transaction->package?->name ?? $review->transaction->transaction_code }})</span>
                    </div>
                    <span class="text-sm font-bold text-amber-600">★ {{ $review->rating }}/5</span>
                </div>
                <p class="text-sm text-darkbrown">{{ $review->comment }}</p>

                @if($review->vendor_reply)
                    <div class="bg-cream rounded-xl p-3 text-xs text-darkbrown">
                        <strong>Balasan Anda:</strong> {{ $review->vendor_reply }}
                    </div>
                @else
                    <form method="POST" action="{{ route('vendor.reviews.reply', $review) }}" class="flex gap-2">
                        @csrf
                        <input type="text" name="vendor_reply" required placeholder="Tulis balasan untuk ulasan ini..." class="flex-1 bg-cream rounded-xl px-3 py-2 text-xs">
                        <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-5 py-2 rounded-xl">Balas</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl p-10 text-center border border-dashed border-gray-300">
                <p class="text-sm text-muted">Belum ada ulasan masuk.</p>
            </div>
        @endforelse
    </div>
@endsection
