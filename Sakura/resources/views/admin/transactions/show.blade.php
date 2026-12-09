@extends('layouts.admin')

@section('title', 'Detail Transaksi ' . $transaction->transaction_code . ' - Admin Sakura')

@section('content')
    <a href="{{ route('admin.transactions.index') }}" class="text-xs text-slate-500 hover:text-slate-800">&larr; Kembali ke Monitoring Transaksi</a>

    <div class="mt-3 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">{{ $transaction->transaction_code }}</h1>
            <p class="text-sm text-slate-500">Pelanggan: <strong>{{ $transaction->user->name }}</strong> • Vendor: <strong>{{ $transaction->vendorProfile->brand_name }}</strong> • Acara: <strong>{{ $transaction->event_date->format('d M Y') }}</strong></p>
        </div>
        <span class="px-3.5 py-1 rounded-full text-xs font-bold {{ $transaction->status->badgeClass() }}">
            {{ $transaction->status->label() }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm space-y-4">
            <h2 class="font-bold text-slate-800">Riwayat Rincian Biaya</h2>
            @forelse($transaction->quotes as $quote)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 text-xs space-y-2">
                    <div class="flex justify-between font-bold">
                        <span>Versi v{{ $quote->version }} ({{ $quote->status }})</span>
                        <span>Rp {{ number_format($quote->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <ul class="space-y-1">
                        @foreach($quote->items as $item)
                            <li class="flex justify-between">
                                <span>{{ $item->item_name }} ({{ $item->quantity }}x)</span>
                                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada rincian biaya.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm space-y-4">
            <h2 class="font-bold text-slate-800">Jadwal Termin & Bukti Pembayaran</h2>
            @forelse($transaction->paymentSchedules as $schedule)
                <div class="p-4 rounded-xl border border-slate-200 text-xs space-y-2">
                    <div class="flex justify-between font-bold">
                        <span>{{ $schedule->term_name }} ({{ $schedule->status }})</span>
                        <span>Rp {{ number_format($schedule->amount, 0, ',', '.') }}</span>
                    </div>
                    @foreach($schedule->payments as $pay)
                        <div class="bg-slate-50 p-2.5 rounded-lg flex justify-between items-center">
                            <span>{{ $pay->sender_bank_name }} - {{ $pay->sender_account_name }} ({{ $pay->status }})</span>
                            <a href="{{ route('payments.proof', $pay) }}" target="_blank" class="text-brown font-semibold hover:underline">Lihat Bukti</a>
                        </div>
                    @endforeach
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada jadwal termin pembayaran.</p>
            @endforelse

            @if($transaction->review)
                <div class="pt-4 border-t border-slate-200 text-xs space-y-1">
                    <p class="font-bold text-slate-800">Ulasan Pelanggan (★ {{ $transaction->review->rating }}/5)</p>
                    <p>{{ $transaction->review->comment }}</p>
                    @if($transaction->review->vendor_reply)
                        <p class="text-slate-500"><strong>Balasan Vendor:</strong> {{ $transaction->review->vendor_reply }}</p>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
