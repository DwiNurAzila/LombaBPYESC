@extends('layouts.public')

@section('title', 'Detail Transaksi ' . $transaction->transaction_code . ' - Sakura')

@section('content')
<div class="max-w-6xl mx-auto px-4 lg:px-8 py-10 space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <a href="{{ route('pelanggan.pesanan') }}" class="text-xs text-brown hover:underline">&larr; Kembali ke Pesanan Saya</a>
            <h1 class="font-serif text-3xl text-darkbrown mt-2">{{ $transaction->transaction_code }}</h1>
            <p class="text-sm text-muted">{{ $transaction->vendorProfile->brand_name }} • {{ $transaction->package?->name }} • Tanggal Acara: <strong>{{ $transaction->event_date->format('d M Y') }}</strong></p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($transaction->contract)
                <a href="{{ route('documents.contract', $transaction) }}" class="bg-white border border-gray-200 text-darkbrown text-xs font-semibold px-3 py-1.5 rounded-xl hover:bg-cream">Lihat Kontrak</a>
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

    <!-- 1. Rincian Biaya (Quote) -->
    <section class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-4">
        <div class="flex justify-between items-center">
            <h2 class="font-serif text-2xl text-darkbrown">Rincian Biaya</h2>
            @if($transaction->consultation)
                <a href="{{ route('pelanggan.konsultasi.show', $transaction->consultation) }}" class="text-xs text-brown hover:underline font-medium">Buka Chat Konsultasi</a>
            @endif
        </div>

        @forelse($transaction->quotes as $quote)
            <div class="rounded-2xl border {{ $quote->status === 'approved' ? 'border-green-300 bg-green-50/40' : ($quote->status === 'submitted' ? 'border-peach bg-cream/40' : 'border-gray-200 bg-gray-50/60') }} p-5 space-y-4">
                <div class="flex flex-wrap justify-between items-center gap-2">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-sm text-darkbrown">Versi v{{ $quote->version }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                            {{ $quote->status === 'approved' ? 'bg-green-100 text-green-700' : ($quote->status === 'submitted' ? 'bg-amber-100 text-amber-800' : ($quote->status === 'revision_requested' ? 'bg-red-100 text-red-700' : 'bg-gray-200 text-gray-600')) }}">
                            {{ $quote->status }}
                        </span>
                    </div>
                    <span class="text-sm font-bold text-darkbrown">Total: Rp {{ number_format($quote->total_amount, 0, ',', '.') }}</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="border-b border-gray-200 text-muted">
                            <tr>
                                <th class="py-2 pr-3">Item</th>
                                <th class="py-2 px-3">Qty</th>
                                <th class="py-2 px-3">Harga Satuan</th>
                                <th class="py-2 pl-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($quote->items as $item)
                            <tr>
                                <td class="py-2.5 pr-3">
                                    <p class="font-semibold text-darkbrown">{{ $item->item_name }}</p>
                                    @if($item->customer_comment)
                                        <p class="text-[11px] text-red-600 mt-0.5">Komentar revisi: {{ $item->customer_comment }}</p>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3">{{ $item->quantity }}</td>
                                <td class="py-2.5 px-3">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="py-2.5 pl-3 text-right font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-xs text-muted flex flex-wrap gap-4">
                    <span>DP {{ $quote->dp_percentage }}% ({{ $quote->dp_due_date?->format('d M Y') ?? '-' }})</span>
                    <span>Pelunasan {{ 100 - $quote->dp_percentage - ($quote->retention_percentage ?? 0) }}% ({{ $quote->final_due_date?->format('d M Y') ?? '-' }})</span>
                    @if(($quote->retention_percentage ?? 0) > 0)
                        <span>Retensi {{ $quote->retention_percentage }}% (Setelah Acara)</span>
                    @endif
                </div>

                @if($quote->cancellationRules->isNotEmpty())
                    <div class="bg-white/80 rounded-xl p-3 text-[11px] text-muted border border-gray-200">
                        <strong class="text-darkbrown block mb-1">Aturan Pembatalan:</strong>
                        @foreach($quote->cancellationRules as $rule)
                            <div>• {{ $rule->description }}</div>
                        @endforeach
                    </div>
                @endif

                @if($quote->notes)<p class="text-xs text-darkbrown">Catatan Vendor: {{ $quote->notes }}</p>@endif
                @if($quote->customer_feedback)<p class="text-xs text-red-600">Catatan Revisi Anda: {{ $quote->customer_feedback }}</p>@endif

                @if($quote->status === 'submitted' && !$transaction->hasApprovedQuote())
                    <div class="pt-4 border-t border-gray-200 space-y-4">
                        <form method="POST" action="{{ route('pelanggan.quote.approve', [$transaction, $quote]) }}">
                            @csrf
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-6 py-2.5 rounded-xl shadow-sm">
                                ✓ Setujui Rincian Biaya Ini
                            </button>
                        </form>

                        <form method="POST" action="{{ route('pelanggan.quote.revision', [$transaction, $quote]) }}" class="bg-white rounded-xl p-4 border border-gray-200 space-y-3">
                            @csrf
                            <p class="text-xs font-bold text-darkbrown">Atau Minta Revisi (komentar per item):</p>
                            @foreach($quote->items as $item)
                                <div>
                                    <label class="text-[11px] text-muted block">Komentar untuk "{{ $item->item_name }}"</label>
                                    <input type="text" name="item_comments[{{ $item->id }}]" placeholder="Opsional" class="mt-1 w-full bg-cream rounded-lg px-3 py-1.5 text-xs">
                                </div>
                            @endforeach
                            <div>
                                <label class="text-[11px] text-muted block">Catatan Revisi Umum</label>
                                <textarea name="customer_feedback" rows="2" class="mt-1 w-full bg-cream rounded-lg px-3 py-1.5 text-xs"></textarea>
                            </div>
                            <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold px-5 py-2 rounded-lg">
                                Minta Revisi Rincian
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <p class="text-sm text-muted">Vendor sedang menyusun rincian biaya untuk Anda.</p>
        @endforelse

        @if($transaction->canBeCancelled())
            <form method="POST" action="{{ route('pelanggan.transaksi.cancel', $transaction) }}" class="pt-4 border-t border-gray-100 flex flex-col sm:flex-row gap-2 items-stretch sm:items-center" onsubmit="return confirm('Batalkan pesanan ini?');">
                @csrf
                <input type="text" name="cancellation_reason" placeholder="Alasan pembatalan (opsional)" class="flex-1 bg-cream rounded-xl px-3 py-2 text-xs">
                <button type="submit" class="bg-white border border-red-300 text-red-600 hover:bg-red-50 text-xs font-semibold px-4 py-2 rounded-xl">
                    Batalkan Pesanan (Sebelum DP)
                </button>
            </form>
        @endif
    </section>

    <!-- 2. Jadwal Termin, Invoice & Pembayaran Manual -->
    @if($transaction->paymentSchedules->isNotEmpty())
    <section class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-4">
        <h2 class="font-serif text-2xl text-darkbrown">Pembayaran Termin & Invoice</h2>
        <div class="bg-cream rounded-xl p-4 text-xs text-darkbrown">
            <strong>Rekening Tujuan Vendor:</strong>
            {{ $transaction->vendorProfile->bank_name ?? 'Bank' }} - {{ $transaction->vendorProfile->bank_account_number ?? '-' }}
            a.n. {{ $transaction->vendorProfile->bank_account_holder ?? $transaction->vendorProfile->brand_name }}
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($transaction->paymentSchedules as $schedule)
                @php $inv = $transaction->invoices->firstWhere('payment_schedule_id', $schedule->id); @endphp
                <div class="border border-gray-200 rounded-2xl p-5 space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-sm text-darkbrown">{{ $schedule->term_name }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                            {{ $schedule->status === 'paid' ? 'bg-green-100 text-green-700' : ($schedule->status === 'waiting_confirmation' ? 'bg-blue-100 text-blue-700' : ($schedule->status === 'rejected' || $schedule->status === 'overdue' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800')) }}">
                            {{ $schedule->status }}
                        </span>
                    </div>
                    <p class="text-lg font-bold text-darkbrown">Rp {{ number_format($schedule->amount, 0, ',', '.') }}</p>
                    <div class="flex justify-between items-center text-xs text-muted">
                        <span>Jatuh tempo: {{ $schedule->due_date?->format('d M Y') ?? '-' }}</span>
                        @if($inv)
                            <a href="{{ route('documents.invoice.pdf', $inv) }}" class="text-brown font-semibold hover:underline">Invoice PDF</a>
                        @endif
                    </div>

                    @foreach($schedule->payments as $pay)
                        <div class="bg-gray-50 rounded-xl p-3 text-xs space-y-1">
                            <div class="flex justify-between">
                                <span class="font-semibold">{{ $pay->sender_bank_name }} - {{ $pay->sender_account_name }}</span>
                                <span class="uppercase font-bold">{{ $pay->status }}</span>
                            </div>
                            @if($pay->rejection_reason)
                                <p class="text-red-600">Alasan ditolak: {{ $pay->rejection_reason }}</p>
                            @endif
                            <a href="{{ route('payments.proof', $pay) }}" target="_blank" class="text-brown hover:underline inline-block">Lihat Bukti Transfer</a>
                        </div>
                    @endforeach

                    @if(in_array($schedule->status, ['unpaid', 'rejected', 'overdue']) && $transaction->hasApprovedQuote())
                        <form method="POST" action="{{ route('pelanggan.payment.upload', [$transaction, $schedule]) }}" enctype="multipart/form-data" class="pt-3 border-t border-gray-100 space-y-2">
                            @csrf
                            <input type="text" name="sender_bank_name" required placeholder="Bank Pengirim (misal: BCA)" class="w-full bg-cream rounded-lg px-3 py-2 text-xs">
                            <input type="text" name="sender_account_name" required placeholder="Nama Pemilik Rekening Pengirim" class="w-full bg-cream rounded-lg px-3 py-2 text-xs">
                            <input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-xs text-gray-600">
                            <button type="submit" class="w-full bg-brown hover:bg-darkbrown text-white text-xs font-semibold py-2.5 rounded-xl">
                                Upload Bukti {{ $schedule->term_name }}
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- 3. Reschedule & Pembatalan Setelah DP / Refund -->
    @if(in_array($transaction->status, [\App\Enums\TransactionStatus::PENDING_PAYMENT, \App\Enums\TransactionStatus::SCHEDULED]) || $transaction->cancellations->isNotEmpty() || $transaction->rescheduleRequests->isNotEmpty())
    <section class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
        <h2 class="font-serif text-2xl text-darkbrown">Reschedule, Pembatalan & Refund</h2>

        @if(in_array($transaction->status, [\App\Enums\TransactionStatus::PENDING_PAYMENT, \App\Enums\TransactionStatus::SCHEDULED]))
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <form method="POST" action="{{ route('pelanggan.reschedule.request', $transaction) }}" class="bg-cream/60 rounded-2xl p-4 space-y-2.5">
                    @csrf
                    <h3 class="text-xs font-bold text-darkbrown uppercase">Ajukan Reschedule (1x Gratis)</h3>
                    <input type="date" name="new_event_date" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full bg-white rounded-xl px-3 py-2 text-xs border border-gray-200">
                    <input type="text" name="reason" required placeholder="Alasan perubahan tanggal..." class="w-full bg-white rounded-xl px-3 py-2 text-xs border border-gray-200">
                    <button type="submit" class="bg-brown text-white text-xs font-semibold px-4 py-2 rounded-xl">Ajukan Reschedule</button>
                </form>

                @if($transaction->status === \App\Enums\TransactionStatus::SCHEDULED)
                <form method="POST" action="{{ route('pelanggan.transaksi.cancel-after-dp', $transaction) }}" class="bg-red-50/60 rounded-2xl p-4 space-y-2.5 border border-red-100" onsubmit="return confirm('Batalkan transaksi setelah DP? Refund mengikuti aturan pembatalan yang disepakati.');">
                    @csrf
                    <h3 class="text-xs font-bold text-red-700 uppercase">Pembatalan Setelah DP</h3>
                    <input type="text" name="reason" required placeholder="Alasan pembatalan..." class="w-full bg-white rounded-xl px-3 py-2 text-xs border border-red-200">
                    <button type="submit" class="bg-red-600 text-white text-xs font-semibold px-4 py-2 rounded-xl">Batalkan & Hitung Refund</button>
                </form>
                @endif
            </div>
        @endif

        @foreach($transaction->rescheduleRequests as $req)
            <div class="bg-cream rounded-xl p-3 text-xs flex justify-between items-center">
                <span>Reschedule {{ $req->old_event_date->format('d M Y') }} → <strong>{{ $req->new_event_date->format('d M Y') }}</strong> ({{ $req->reason }})</span>
                <span class="uppercase font-bold">{{ $req->status }}</span>
            </div>
        @endforeach

        @foreach($transaction->cancellations as $cancel)
            @if($cancel->refund)
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs space-y-2">
                    <div class="flex justify-between font-bold">
                        <span>Refund Pembatalan: Rp {{ number_format($cancel->refund->amount, 0, ',', '.') }}</span>
                        <span class="uppercase">{{ $cancel->refund->status }}</span>
                    </div>
                    @if($cancel->refund->proof_path)
                        <a href="{{ route('refunds.proof', $cancel->refund) }}" target="_blank" class="text-brown font-semibold hover:underline inline-block">Lihat Bukti Refund</a>
                    @endif
                    @if($cancel->refund->status === 'proof_uploaded')
                        <form method="POST" action="{{ route('pelanggan.refund.confirm', $cancel->refund) }}">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white text-xs font-semibold px-4 py-1.5 rounded-lg">Konfirmasi Refund Diterima</button>
                        </form>
                    @endif
                </div>
            @endif
        @endforeach
    </section>
    @endif

    <!-- 4. Dokumentasi Hari-H & Konfirmasi 2 Arah -->
    @if(in_array($transaction->status, [\App\Enums\TransactionStatus::SCHEDULED, \App\Enums\TransactionStatus::EVENT_DONE, \App\Enums\TransactionStatus::COMPLETED]))
    <section class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="font-serif text-2xl text-darkbrown">Dokumentasi Hari-H</h2>
            @if($transaction->orderSchedule && !$transaction->orderSchedule->customer_confirmed_done_at)
                <form method="POST" action="{{ route('pelanggan.event-done.confirm', $transaction) }}">
                    @csrf
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-4 py-2 rounded-xl">
                        ✓ Konfirmasi Acara Selesai (Pelanggan)
                    </button>
                </form>
            @endif
        </div>

        <form method="POST" action="{{ route('pelanggan.documentation.store', $transaction) }}" enctype="multipart/form-data" class="bg-cream/60 rounded-xl p-3 flex flex-col sm:flex-row gap-2 items-stretch sm:items-center">
            @csrf
            <input type="file" name="photo" accept="image/*" required class="text-xs">
            <input type="text" name="caption" placeholder="Keterangan foto dari Anda (opsional)" class="flex-1 bg-white rounded-lg px-3 py-1.5 text-xs border border-gray-200">
            <button type="submit" class="bg-brown text-white text-xs font-semibold px-4 py-2 rounded-lg">Upload Foto</button>
        </form>

        @if($transaction->documentations->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($transaction->documentations as $doc)
                    <div class="rounded-2xl overflow-hidden border border-gray-100 bg-cream">
                        <img src="{{ Storage::url($doc->image_path) }}" alt="Dokumentasi" class="h-44 w-full object-cover">
                        @if($doc->caption)<p class="p-3 text-xs text-darkbrown">{{ $doc->caption }}</p>@endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>
    @endif

    <!-- 5. Ulasan & Laporkan Review -->
    @if($transaction->status === \App\Enums\TransactionStatus::COMPLETED)
    <section class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-4">
        <h2 class="font-serif text-2xl text-darkbrown">Ulasan Anda</h2>
        @if($transaction->review)
            <div class="bg-cream rounded-2xl p-4 space-y-2">
                <div class="flex justify-between items-center">
                    <p class="text-sm font-bold text-amber-600">Rating: ★ {{ $transaction->review->rating }}/5</p>
                    <form method="POST" action="{{ route('reviews.report', $transaction->review) }}" class="flex gap-1">
                        @csrf
                        <input type="text" name="reason" required placeholder="Alasan lapor..." class="bg-white rounded-lg px-2 py-1 text-[11px] border border-gray-200">
                        <button type="submit" class="text-[11px] text-red-600 font-semibold px-2 py-1 hover:underline">Laporkan</button>
                    </form>
                </div>
                <p class="text-sm text-darkbrown">{{ $transaction->review->comment }}</p>
                @if($transaction->review->vendor_reply)
                    <div class="bg-white rounded-xl p-3 text-xs text-darkbrown border border-peach">
                        <strong>Balasan Vendor:</strong> {{ $transaction->review->vendor_reply }}
                    </div>
                @endif
            </div>
        @else
            <form method="POST" action="{{ route('pelanggan.review.store', $transaction) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Rating (1 - 5)</label>
                    <select name="rating" required class="bg-cream rounded-xl px-4 py-2.5 text-sm">
                        <option value="5">5 - Sangat Puas</option>
                        <option value="4">4 - Puas</option>
                        <option value="3">3 - Cukup</option>
                        <option value="2">2 - Kurang</option>
                        <option value="1">1 - Tidak Puas</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Komentar Ulasan</label>
                    <textarea name="comment" rows="3" required placeholder="Bagikan pengalaman Anda bersama vendor ini..." class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm"></textarea>
                </div>
                <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-6 py-2.5 rounded-xl">Kirim Ulasan</button>
            </form>
        @endif
    </section>
    @endif

    <!-- 6. Sengketa (P3) -->
    @if($transaction->hasApprovedQuote())
    <section class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-4">
        <h2 class="font-serif text-xl text-darkbrown">Pusat Sengketa</h2>
        @forelse($transaction->disputes as $dispute)
            <div class="bg-red-50/50 border border-red-200 rounded-xl p-4 text-xs space-y-2">
                <div class="flex justify-between font-bold">
                    <span>{{ $dispute->title }}</span>
                    <span class="uppercase">{{ $dispute->status }}</span>
                </div>
                <p>{{ $dispute->description }}</p>
                @if($dispute->admin_decision)
                    <p class="bg-white p-2 rounded border border-green-200 text-green-800"><strong>Keputusan Admin:</strong> {{ $dispute->admin_decision }}</p>
                @endif
                @foreach($dispute->evidences as $ev)
                    <a href="{{ route('disputes.evidence.view', $ev) }}" target="_blank" class="text-brown underline mr-3">Bukti: {{ $ev->description ?? 'File' }}</a>
                @endforeach
            </div>
        @empty
            <p class="text-xs text-muted">Tidak ada sengketa pada transaksi ini.</p>
        @endforelse

        <form method="POST" action="{{ route('disputes.store', $transaction) }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-gray-100">
            @csrf
            <input type="text" name="title" required placeholder="Judul kendala / sengketa" class="bg-cream rounded-xl px-3 py-2 text-xs">
            <input type="file" name="evidence" accept=".pdf,.jpg,.jpeg,.png" class="text-xs">
            <textarea name="description" rows="2" required placeholder="Jelaskan kronologi kendala..." class="md:col-span-2 bg-cream rounded-xl px-3 py-2 text-xs"></textarea>
            <div class="md:col-span-2">
                <button type="submit" class="bg-slate-800 text-white text-xs font-semibold px-4 py-2 rounded-xl">Ajukan Sengketa ke Admin</button>
            </div>
        </form>
    </section>
    @endif
</div>
@endsection
