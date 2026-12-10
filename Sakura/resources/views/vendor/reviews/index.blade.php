@extends('layouts.vendor')

@section('title', 'Review Pelanggan - Sakura Vendor')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl text-darkbrown">Review Pelanggan</h1>
            <p class="text-sm text-muted mt-1">Lihat ulasan dari pelanggan dan kirim satu balasan resmi per ulasan.</p>
        </div>
        <div class="bg-white rounded-2xl px-4 py-2.5 border border-brown/15 shadow-2xs flex items-center gap-2 self-start sm:self-auto">
            <span class="text-amber-500 text-base">★</span>
            <span class="text-sm font-bold text-darkbrown">{{ number_format(auth()->user()->freshVendorProfile()?->rating ?? 0, 1) }}</span>
            <span class="text-xs text-muted">({{ $reviews->count() }} Ulasan)</span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 rounded-r-xl mb-6 text-sm">{{ session('error') }}</div>
    @endif

    <div class="space-y-4">
        @forelse($reviews as $review)
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-brown/10 shadow-[0_6px_25px_-6px_rgba(74,53,37,0.06)] space-y-3">
                <div class="flex flex-wrap justify-between items-center gap-2">
                    <div>
                        <strong class="text-darkbrown font-serif text-lg">{{ $review->user->name }}</strong>
                        <span class="text-xs text-muted ml-2">({{ $review->transaction->package?->name ?? $review->transaction->transaction_code }})</span>
                    </div>
                    <span class="bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1 rounded-full text-xs font-bold">★ {{ $review->rating }}/5</span>
                </div>
                <p class="text-sm text-darkbrown leading-relaxed">{{ $review->comment }}</p>

                @if($review->vendor_reply)
                    <div class="bg-[#FDF2EA] border border-[#F3DFD1] rounded-2xl p-3.5 text-xs text-darkbrown">
                        <strong class="text-brown">Balasan Resmi Anda:</strong> {{ $review->vendor_reply }}
                    </div>
                @else
                    <form method="POST" action="{{ route('vendor.reviews.reply', $review) }}" class="flex flex-col sm:flex-row gap-2 pt-1">
                        @csrf
                        <input type="text" name="vendor_reply" required placeholder="Tulis balasan profesional untuk ulasan ini..." class="flex-1 bg-[#FAF6F1] border border-brown/15 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-brown">
                        <button type="submit" class="bg-[#6F533D] hover:bg-[#4A3525] text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition-colors shrink-0">Kirim Balasan</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-3xl p-10 text-center border border-dashed border-brown/25">
                <p class="font-serif text-lg text-darkbrown mb-1">Belum Ada Ulasan Masuk</p>
                <p class="text-sm text-muted">Ulasan dari pengantin setelah acara selesai akan tampil di sini.</p>
            </div>
        @endforelse
    </div>
@endsection
