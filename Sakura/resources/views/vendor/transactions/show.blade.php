@extends('layouts.vendor')

@section('title', 'Kelola Transaksi ' . $transaction->transaction_code . ' - Sakura Vendor')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <a href="{{ route('vendor.transactions.index') }}" class="text-xs text-brown hover:underline">&larr; Kembali ke Transaksi</a>
            <h1 class="font-serif text-3xl text-darkbrown mt-2">{{ $transaction->transaction_code }}</h1>
            <p class="text-sm text-muted">Pelanggan: <strong>{{ $transaction->user->name }}</strong> • Paket: <strong>{{ $transaction->package?->name ?? '-' }}</strong> • Tanggal Acara: <strong>{{ $transaction->event_date->format('d M Y') }}</strong></p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($transaction->contract)
                <a href="{{ route('documents.contract', $transaction) }}" class="bg-white border border-gray-200 text-darkbrown text-xs font-semibold px-3 py-1.5 rounded-xl">Lihat Kontrak</a>
                <a href="{{ route('documents.contract.pdf', $transaction) }}" class="bg-darkbrown text-white text-xs font-semibold px-3 py-1.5 rounded-xl">Kontrak PDF</a>
            @endif
            <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold {{ $transaction->status->badgeClass() }}">
                {{ $transaction->status->label() }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl text-sm">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl text-sm">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <!-- 1. Form Rincian Biaya & Riwayat Versi -->
    <section class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
        <div class="flex justify-between items-center">
            <h2 class="font-serif text-2xl text-darkbrown">Rincian Biaya (Quote)</h2>
            @if($transaction->hasApprovedQuote())
                <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">✓ Terkunci (Disetujui Pelanggan)</span>
            @endif
        </div>

        <!-- Riwayat Versi Sebelumnya / Saat Ini -->
        @foreach($transaction->quotes as $quote)
            <div class="rounded-2xl border {{ $quote->status === 'approved' ? 'border-green-300 bg-green-50/40' : ($quote->status === 'revision_requested' ? 'border-red-200 bg-red-50/40' : 'border-gray-200 bg-cream/40') }} p-4 space-y-3">
                <div class="flex justify-between items-center text-sm">
                    <div>
                        <strong>Versi v{{ $quote->version }}</strong>
                        <span class="ml-2 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-white border">{{ $quote->status }}</span>
                    </div>
                    <strong class="text-darkbrown">Rp {{ number_format($quote->total_amount, 0, ',', '.') }}</strong>
                </div>
                <ul class="text-xs space-y-1">
                    @foreach($quote->items as $item)
                        <li class="flex justify-between items-start border-b border-gray-200/60 py-1 last:border-0">
                            <div>
                                <span>{{ $item->item_name }} ({{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }})</span>
                                @if($item->customer_comment)
                                    <p class="text-red-600 font-semibold">Komentar Pelanggan: {{ $item->customer_comment }}</p>
                                @endif
                            </div>
                            <span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                @if($quote->customer_feedback)
                    <p class="text-xs text-red-700 bg-white rounded-lg p-2 border border-red-200"><strong>Catatan Revisi Pelanggan:</strong> {{ $quote->customer_feedback }}</p>
                @endif
            </div>
        @endforeach

        <!-- Form Kirim / Revisi Rincian Biaya (Hanya jika belum approved & status aktif) -->
        @if(!$transaction->hasApprovedQuote() && in_array($transaction->status, [\App\Enums\TransactionStatus::PENDING_QUOTE, \App\Enums\TransactionStatus::PENDING_CUSTOMER_APPROVAL]))
            @php
                $prevQuote = $transaction->latestQuote;
                $seedItems = $prevQuote ? $prevQuote->items : collect([
                    (object)['item_name' => $transaction->package?->name ?? 'Paket Wedding Organizer', 'quantity' => 1, 'unit_price' => $transaction->package?->base_price ?? 15000000],
                    (object)['item_name' => '', 'quantity' => 1, 'unit_price' => 0],
                ]);
            @endphp
            <form method="POST" action="{{ route('vendor.transactions.quote.store', $transaction) }}" class="pt-4 border-t border-gray-100 space-y-4">
                @csrf
                <h3 class="font-semibold text-sm text-darkbrown">
                    {{ $prevQuote ? 'Kirim Rincian Versi Baru (v' . ($prevQuote->version + 1) . ')' : 'Buat & Kirim Rincian Biaya (v1)' }}
                </h3>

                <div id="quote-items-container" class="space-y-2">
                    @foreach($seedItems as $idx => $item)
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-2 quote-item-row">
                        <input type="text" name="items[{{ $idx }}][item_name]" value="{{ $item->item_name }}" required placeholder="Nama item biaya" class="md:col-span-6 bg-cream rounded-xl px-3 py-2 text-xs">
                        <input type="number" name="items[{{ $idx }}][quantity]" value="{{ $item->quantity }}" min="1" required placeholder="Qty" class="md:col-span-2 bg-cream rounded-xl px-3 py-2 text-xs">
                        <input type="number" name="items[{{ $idx }}][unit_price]" value="{{ $item->unit_price }}" min="0" required placeholder="Harga satuan (Rp)" class="md:col-span-4 bg-cream rounded-xl px-3 py-2 text-xs">
                    </div>
                    @endforeach
                </div>

                <button type="button" onclick="addQuoteItemRow()" class="text-xs text-brown font-semibold hover:underline">+ Tambah Baris Item</button>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pt-2">
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Persentase DP (%)</label>
                        <input type="number" name="dp_percentage" value="{{ old('dp_percentage', $prevQuote?->dp_percentage ?? 30) }}" min="10" max="90" required class="w-full bg-cream rounded-xl px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Retensi Setelah Acara (%)</label>
                        <input type="number" name="retention_percentage" value="{{ old('retention_percentage', $prevQuote?->retention_percentage ?? 0) }}" min="0" max="30" class="w-full bg-cream rounded-xl px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Jatuh Tempo DP</label>
                        <input type="date" name="dp_due_date" value="{{ old('dp_due_date', $prevQuote?->dp_due_date?->format('Y-m-d') ?? now()->addDays(3)->format('Y-m-d')) }}" required class="w-full bg-cream rounded-xl px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-darkbrown block mb-1">Jatuh Tempo Pelunasan</label>
                        <input type="date" name="final_due_date" value="{{ old('final_due_date', $prevQuote?->final_due_date?->format('Y-m-d') ?? $transaction->event_date->format('Y-m-d')) }}" required class="w-full bg-cream rounded-xl px-3 py-2 text-xs">
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Catatan Tambahan</label>
                    <textarea name="notes" rows="2" class="w-full bg-cream rounded-xl px-3 py-2 text-xs">{{ old('notes', $prevQuote?->notes) }}</textarea>
                </div>

                <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-6 py-2.5 rounded-xl">
                    Kirim Rincian Biaya ke Pelanggan →
                </button>
            </form>
        @endif
    </section>

    <!-- 2. Konfirmasi Pembayaran Termin -->
    @if($transaction->paymentSchedules->isNotEmpty())
    <section class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-4">
        <h2 class="font-serif text-2xl text-darkbrown">Konfirmasi Pembayaran</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($transaction->paymentSchedules as $schedule)
                <div class="border border-gray-200 rounded-2xl p-5 space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-sm text-darkbrown">{{ $schedule->term_name }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-cream text-darkbrown">{{ $schedule->status }}</span>
                    </div>
                    <p class="text-lg font-bold text-darkbrown">Rp {{ number_format($schedule->amount, 0, ',', '.') }}</p>
                    <p class="text-xs text-muted">Jatuh tempo: {{ $schedule->due_date?->format('d M Y') ?? '-' }}</p>

                    @foreach($schedule->payments as $pay)
                        <div class="bg-cream/60 rounded-xl p-3 text-xs space-y-2 border border-peach">
                            <div class="flex justify-between">
                                <span class="font-semibold">{{ $pay->sender_bank_name }} - {{ $pay->sender_account_name }}</span>
                                <span class="uppercase font-bold">{{ $pay->status }}</span>
                            </div>
                            <a href="{{ route('payments.proof', $pay) }}" target="_blank" class="text-brown font-semibold hover:underline inline-block">Lihat Bukti Transfer</a>

                            @if($pay->status === 'pending')
                                <div class="pt-2 border-t border-peach space-y-2">
                                    <form method="POST" action="{{ route('vendor.payments.confirm', $pay) }}">
                                        @csrf
                                        <input type="hidden" name="decision" value="accepted">
                                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white text-xs font-semibold py-2 rounded-lg">
                                            ✓ Diterima (Konfirmasi Pembayaran)
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('vendor.payments.confirm', $pay) }}" class="space-y-1.5">
                                        @csrf
                                        <input type="hidden" name="decision" value="rejected">
                                        <input type="text" name="rejection_reason" required placeholder="Alasan tidak sesuai..." class="w-full bg-white border border-red-200 rounded-lg px-2.5 py-1.5 text-xs">
                                        <button type="submit" class="w-full bg-white border border-red-300 text-red-600 hover:bg-red-50 text-xs font-semibold py-1.5 rounded-lg">
                                            Tidak Sesuai
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- 3. Hari-H: Upload Dokumentasi & Tandai Selesai -->
    @if(in_array($transaction->status, [\App\Enums\TransactionStatus::SCHEDULED, \App\Enums\TransactionStatus::EVENT_DONE, \App\Enums\TransactionStatus::COMPLETED]))
    <section class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-serif text-2xl text-darkbrown">Dokumentasi Hari-H & Penyelesaian Acara</h2>
                <p class="text-xs text-muted">Unggah foto dokumentasi pekerjaan dan tandai acara selesai agar pelanggan dapat melunasi sisa pembayaran.</p>
            </div>
            @if($transaction->status === \App\Enums\TransactionStatus::SCHEDULED)
                <form method="POST" action="{{ route('vendor.transactions.event-done', $transaction) }}">
                    @csrf
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl">
                        ✓ Tandai Acara Selesai
                    </button>
                </form>
            @endif
        </div>

        <form method="POST" action="{{ route('vendor.transactions.documentation.store', $transaction) }}" enctype="multipart/form-data" class="bg-cream/60 rounded-2xl p-4 flex flex-col md:flex-row gap-3 items-stretch md:items-center">
            @csrf
            <input type="file" name="photo" accept="image/*" required class="text-xs">
            <input type="text" name="caption" placeholder="Keterangan foto (misal: Prosesi Akad Nikah)" class="flex-1 bg-white rounded-xl px-3 py-2 text-xs border border-gray-200">
            <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-5 py-2.5 rounded-xl">
                Upload Dokumentasi
            </button>
        </form>

        @if($transaction->documentations->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($transaction->documentations as $doc)
                    <div class="rounded-xl overflow-hidden border border-gray-100 bg-cream">
                        <img src="{{ Storage::url($doc->image_path) }}" alt="Dokumentasi" class="h-40 w-full object-cover">
                        @if($doc->caption)<p class="p-2.5 text-xs text-darkbrown">{{ $doc->caption }}</p>@endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>
    @endif

    <!-- 4. Review & Balas Review -->
    @if($transaction->review)
    <section class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-3">
        <h2 class="font-serif text-2xl text-darkbrown">Ulasan Pelanggan</h2>
        <p class="text-sm font-bold text-amber-600">Rating: ★ {{ $transaction->review->rating }}/5</p>
        <p class="text-sm text-darkbrown">{{ $transaction->review->comment }}</p>

        @if($transaction->review->vendor_reply)
            <div class="bg-cream rounded-xl p-3 text-xs text-darkbrown">
                <strong>Balasan Anda:</strong> {{ $transaction->review->vendor_reply }}
            </div>
        @else
            <form method="POST" action="{{ route('vendor.reviews.reply', $transaction->review) }}" class="flex gap-2 pt-2">
                @csrf
                <input type="text" name="vendor_reply" required placeholder="Tulis satu balasan resmi..." class="flex-1 bg-cream rounded-xl px-3 py-2 text-xs">
                <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-5 py-2 rounded-xl">Balas</button>
            </form>
        @endif
    </section>
    @endif
    <!-- 5. Reschedule, Pembatalan/Refund & Sengketa -->
    <section class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-4">
        <h2 class="font-serif text-xl text-darkbrown">Reschedule, Refund & Sengketa</h2>

        @foreach($transaction->rescheduleRequests as $req)
            <div class="bg-cream rounded-xl p-4 text-xs space-y-2">
                <div class="flex justify-between font-bold">
                    <span>Permintaan Reschedule: {{ $req->old_event_date->format('d M Y') }} → {{ $req->new_event_date->format('d M Y') }}</span>
                    <span class="uppercase">{{ $req->status }}</span>
                </div>
                <p>Alasan: {{ $req->reason }}</p>
                @if($req->status === 'pending')
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('vendor.reschedules.respond', $req) }}">
                            @csrf
                            <input type="hidden" name="decision" value="approved">
                            <button type="submit" class="bg-green-600 text-white px-3 py-1.5 rounded-lg font-semibold">Setujui Reschedule</button>
                        </form>
                        <form method="POST" action="{{ route('vendor.reschedules.respond', $req) }}">
                            @csrf
                            <input type="hidden" name="decision" value="rejected">
                            <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded-lg font-semibold">Tolak</button>
                        </form>
                    </div>
                @endif
            </div>
        @endforeach

        @foreach($transaction->cancellations as $cancel)
            @if($cancel->refund)
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs space-y-2">
                    <div class="flex justify-between font-bold">
                        <span>Kewajiban Refund: Rp {{ number_format($cancel->refund->amount, 0, ',', '.') }}</span>
                        <span class="uppercase">{{ $cancel->refund->status }}</span>
                    </div>
                    @if($cancel->refund->status === 'pending_transfer')
                        <form method="POST" action="{{ route('vendor.refunds.proof', $cancel->refund) }}" enctype="multipart/form-data" class="flex gap-2 items-center">
                            @csrf
                            <input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png" required class="text-xs">
                            <button type="submit" class="bg-brown text-white px-4 py-1.5 rounded-lg font-semibold">Upload Bukti Transfer Refund</button>
                        </form>
                    @endif
                </div>
            @endif
        @endforeach

        @if(!in_array($transaction->status, [\App\Enums\TransactionStatus::COMPLETED, \App\Enums\TransactionStatus::CANCELLED, \App\Enums\TransactionStatus::EXPIRED]))
            <form method="POST" action="{{ route('vendor.transactions.cancel', $transaction) }}" class="flex gap-2 pt-2 border-t border-gray-100" onsubmit="return confirm('Batalkan transaksi ini? Jika dibatalkan vendor, DP kembali 100%.');">
                @csrf
                <input type="text" name="reason" required placeholder="Alasan pembatalan oleh vendor (DP kembali 100%)..." class="flex-1 bg-red-50 border border-red-200 rounded-xl px-3 py-2 text-xs">
                <button type="submit" class="bg-red-600 text-white text-xs font-semibold px-4 py-2 rounded-xl">Batalkan Pesanan</button>
            </form>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
    let quoteItemIndex = {{ isset($seedItems) ? $seedItems->count() : 2 }};
    function addQuoteItemRow() {
        const container = document.getElementById('quote-items-container');
        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 md:grid-cols-12 gap-2 quote-item-row';
        row.innerHTML = `
            <input type="text" name="items[${quoteItemIndex}][item_name]" required placeholder="Nama item biaya" class="md:col-span-6 bg-cream rounded-xl px-3 py-2 text-xs">
            <input type="number" name="items[${quoteItemIndex}][quantity]" value="1" min="1" required class="md:col-span-2 bg-cream rounded-xl px-3 py-2 text-xs">
            <input type="number" name="items[${quoteItemIndex}][unit_price]" value="0" min="0" required class="md:col-span-4 bg-cream rounded-xl px-3 py-2 text-xs">
        `;
        container.appendChild(row);
        quoteItemIndex++;
    }
</script>
@endpush
