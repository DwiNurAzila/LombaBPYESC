@extends('layouts.admin')

@section('title', 'Detail Sengketa - Admin Sakura')

@section('content')
    <a href="{{ route('admin.disputes.index') }}" class="text-xs text-slate-500 hover:text-slate-800">&larr; Kembali ke Daftar Sengketa</a>
    <h1 class="text-2xl font-bold text-slate-800 mt-2 mb-6">{{ $dispute->title }} ({{ $dispute->transaction->transaction_code }})</h1>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm space-y-3 text-sm">
                <p><strong>Pelapor:</strong> {{ $dispute->opener->name }} • <strong>Status:</strong> <span class="uppercase font-bold">{{ $dispute->status }}</span></p>
                <p>{{ $dispute->description }}</p>
                <div class="pt-3 border-t border-slate-100">
                    <strong class="text-xs uppercase block mb-2">Bukti Terunggah:</strong>
                    @forelse($dispute->evidences as $ev)
                        <a href="{{ route('disputes.evidence.view', $ev) }}" target="_blank" class="text-xs text-brown underline block">{{ $ev->description ?? 'Bukti' }} ({{ $ev->uploader->name }})</a>
                    @empty
                        <p class="text-xs text-slate-400">Tidak ada file bukti.</p>
                    @endforelse
                </div>
            </div>

            @if($dispute->transaction->consultation)
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm space-y-2 text-xs">
                <h2 class="font-bold text-slate-800 text-sm mb-2">Riwayat Chat Konsultasi</h2>
                @foreach($dispute->transaction->consultation->messages as $msg)
                    <div class="p-2 bg-slate-50 rounded"><strong>{{ $msg->sender->name }}:</strong> {{ $msg->body }}</div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm h-fit space-y-4">
            <h2 class="font-bold text-slate-800">Keputusan Admin</h2>
            <form method="POST" action="{{ route('admin.disputes.resolve', $dispute) }}" class="space-y-3">
                @csrf
                <select name="status" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    <option value="resolved_customer">Menangkan Pelanggan (Refund)</option>
                    <option value="resolved_vendor">Menangkan Vendor</option>
                    <option value="closed">Tutup Sengketa</option>
                </select>
                <textarea name="admin_decision" rows="4" required placeholder="Tuliskan keputusan resmi admin..." class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">{{ $dispute->admin_decision }}</textarea>
                <button type="submit" class="w-full bg-slate-900 text-white text-sm font-medium py-2.5 rounded-lg">Simpan Keputusan</button>
            </form>
        </div>
    </div>
@endsection
