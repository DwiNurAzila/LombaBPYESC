@extends('layouts.vendor')

@section('title', 'Detail Konsultasi - Sakura Vendor')

@section('content')
    <a href="{{ route('vendor.consultations.index') }}" class="text-xs text-brown hover:underline">&larr; Kembali ke Daftar Konsultasi</a>

    @if(session('success'))
        <div class="mt-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl text-sm">{{ session('success') }}</div>
    @endif
    @if(session('warning'))
        <div class="mt-4 bg-amber-50 border-l-4 border-amber-500 text-amber-800 p-4 rounded-r-xl text-sm">{{ session('warning') }}</div>
    @endif
    @if(session('error'))
        <div class="mt-4 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl text-sm">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="mt-4 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl text-sm">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if($hasDateConflict)
        <div class="mt-4 bg-red-50 border border-red-200 text-red-800 p-4 rounded-2xl text-sm">
            <strong>Peringatan Bentrok Tanggal:</strong> Tanggal <strong>{{ $consultation->event_date->format('d M Y') }}</strong> sudah memiliki pesanan terkonfirmasi lain di jadwal Anda.
        </div>
    @endif

    <div class="mt-4 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info & Keputusan Konsultasi -->
        <div class="space-y-4">
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm space-y-2">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-cream text-darkbrown">{{ $consultation->status }}</span>
                <h1 class="font-serif text-2xl text-darkbrown">{{ $consultation->user->name }}</h1>
                <p class="text-xs text-muted">{{ $consultation->user->email }} • {{ $consultation->user->whatsapp ?? '-' }}</p>
                <p class="text-xs text-muted">Paket: <strong>{{ $consultation->package?->name ?? '-' }}</strong></p>
                <p class="text-xs text-muted">Tanggal Acara: <strong>{{ $consultation->event_date->format('d M Y') }}</strong></p>

                @if($consultation->status === 'accepted')
                    <div class="mt-3 p-3 bg-cream rounded-xl text-xs space-y-1">
                        <p class="font-semibold text-darkbrown">Media: {{ $consultation->media_type === 'meeting' ? 'Tatap Muka' : 'Chat Online' }}</p>
                        @if($consultation->media_type === 'meeting')
                            <p>Jadwal: {{ $consultation->meeting_date?->format('d M Y') }} {{ $consultation->meeting_time }}</p>
                            <p>Lokasi: {{ $consultation->meeting_location }}</p>
                        @endif
                    </div>
                @endif

                @if($consultation->transaction)
                    <a href="{{ route('vendor.transactions.show', $consultation->transaction) }}" class="mt-3 block w-full bg-brown hover:bg-darkbrown text-white text-xs font-semibold py-2.5 rounded-xl text-center">
                        Susun / Lihat Rincian Biaya →
                    </a>
                @endif
            </div>

            @if($consultation->status === 'pending')
                <!-- Form Terima Konsultasi -->
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm space-y-3">
                    <h2 class="font-serif text-lg text-darkbrown">Terima Konsultasi</h2>
                    <form method="POST" action="{{ route('vendor.consultations.accept', $consultation) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="text-xs font-semibold text-darkbrown block mb-1">Pilih Media Konsultasi</label>
                            <select name="media_type" id="media_type" onchange="toggleMeetingFields()" class="w-full bg-cream rounded-xl px-3 py-2 text-sm">
                                <option value="chat">Chat Online</option>
                                <option value="meeting">Tatap Muka</option>
                            </select>
                        </div>
                        <div id="meeting_fields" class="hidden space-y-2">
                            <input type="date" name="meeting_date" class="w-full bg-cream rounded-xl px-3 py-2 text-xs" placeholder="Tanggal Pertemuan">
                            <input type="text" name="meeting_time" placeholder="Jam (misal: 14:00 WIB)" class="w-full bg-cream rounded-xl px-3 py-2 text-xs">
                            <input type="text" name="meeting_location" placeholder="Lokasi pertemuan / studio" class="w-full bg-cream rounded-xl px-3 py-2 text-xs">
                        </div>
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white text-xs font-semibold py-2.5 rounded-xl">
                            Terima & Mulai Konsultasi
                        </button>
                    </form>

                    <form method="POST" action="{{ route('vendor.consultations.reject', $consultation) }}" class="pt-4 border-t border-gray-100 space-y-2">
                        @csrf
                        <label class="text-xs font-semibold text-red-600 block">Tolak Konsultasi (Alasan Wajib)</label>
                        <textarea name="rejection_reason" rows="2" required placeholder="Alasan penolakan..." class="w-full bg-red-50 border border-red-200 rounded-xl px-3 py-2 text-xs"></textarea>
                        <button type="submit" class="w-full bg-white border border-red-300 text-red-600 hover:bg-red-50 text-xs font-semibold py-2 rounded-xl">
                            Tolak Konsultasi
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Chat Konsultasi -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-serif text-lg text-darkbrown">Chat Konsultasi</h2>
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
                <form method="POST" action="{{ route('vendor.consultations.message', $consultation) }}" class="p-4 border-t border-gray-100 flex gap-2">
                    @csrf
                    <input type="text" name="body" required placeholder="Tulis balasan untuk pelanggan..." class="flex-1 bg-cream rounded-xl px-4 py-2.5 text-sm outline-none">
                    <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-5 py-2.5 rounded-xl">Kirim</button>
                </form>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function toggleMeetingFields() {
        const val = document.getElementById('media_type').value;
        document.getElementById('meeting_fields').classList.toggle('hidden', val !== 'meeting');
    }
</script>
@endpush
