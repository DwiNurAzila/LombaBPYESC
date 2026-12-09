@extends('layouts.public')

@section('title', 'Detail Konsultasi - Sakura')

@section('content')
<div class="max-w-5xl mx-auto px-4 lg:px-8 py-10">
    <a href="{{ route('pelanggan.konsultasi') }}" class="text-xs text-brown hover:underline">&larr; Kembali ke Daftar Konsultasi</a>

    @if(session('success'))
        <div class="mt-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mt-4 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl text-sm">{{ session('error') }}</div>
    @endif

    <div class="mt-4 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info Konsultasi -->
        <div class="bg-cream rounded-2xl p-5 border border-peach space-y-3 h-fit">
            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-white text-darkbrown">{{ $consultation->status }}</span>
            <h1 class="font-serif text-xl text-darkbrown">{{ $consultation->vendorProfile->brand_name }}</h1>
            <p class="text-xs text-muted">Paket: <strong>{{ $consultation->package?->name ?? '-' }}</strong></p>
            <p class="text-xs text-muted">Tanggal Acara: <strong>{{ $consultation->event_date->format('d M Y') }}</strong></p>

            @if($consultation->status === 'accepted')
                <div class="bg-white rounded-xl p-3 text-xs space-y-1 border border-gray-100">
                    <p class="font-semibold text-darkbrown">Media Konsultasi: {{ $consultation->media_type === 'meeting' ? 'Tatap Muka' : 'Chat Online' }}</p>
                    @if($consultation->media_type === 'meeting')
                        <p>Tanggal: {{ $consultation->meeting_date?->format('d M Y') }} {{ $consultation->meeting_time }}</p>
                        <p>Lokasi: {{ $consultation->meeting_location }}</p>
                    @endif
                </div>
            @elseif($consultation->status === 'rejected')
                <div class="bg-red-50 rounded-xl p-3 text-xs text-red-700 border border-red-200">
                    <strong>Alasan Ditolak:</strong> {{ $consultation->rejection_reason }}
                </div>
            @elseif($consultation->status === 'pending')
                <p class="text-[11px] text-muted">Batas respons vendor: {{ $consultation->expires_at?->format('d M Y H:i') }}</p>
            @endif

            @if($consultation->transaction)
                <a href="{{ route('pelanggan.transaksi.show', $consultation->transaction) }}" class="block w-full bg-brown hover:bg-darkbrown text-white text-xs font-semibold py-2.5 rounded-xl text-center">
                    Buka Rincian Biaya & Pembayaran →
                </a>
            @endif
        </div>

        <!-- Chat Konsultasi -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-serif text-lg text-darkbrown">Ruang Chat Konsultasi</h2>
            </div>

            <div class="p-5 space-y-3 max-h-96 overflow-y-auto flex-1">
                @forelse($consultation->messages as $msg)
                    @php $isMine = $msg->sender_id === Auth::id(); @endphp
                    <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[80%] rounded-2xl px-4 py-2.5 text-sm {{ $isMine ? 'bg-brown text-white' : 'bg-cream text-darkbrown' }}">
                            <p class="text-[10px] opacity-75 mb-0.5">{{ $msg->sender->name }} • {{ $msg->created_at->format('d M H:i') }}</p>
                            <p>{{ $msg->body }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-muted text-center py-6">Belum ada pesan.</p>
                @endforelse
            </div>

            @if(!in_array($consultation->status, ['rejected', 'expired', 'cancelled']))
                <form method="POST" action="{{ route('pelanggan.konsultasi.message', $consultation) }}" class="p-4 border-t border-gray-100 flex gap-2">
                    @csrf
                    <input type="text" name="body" required placeholder="Tulis pesan untuk vendor..." class="flex-1 bg-cream rounded-xl px-4 py-2.5 text-sm outline-none">
                    <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-5 py-2.5 rounded-xl">Kirim</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
