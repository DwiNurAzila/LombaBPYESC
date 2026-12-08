@extends('layouts.admin')

@section('title', 'Detail Verifikasi Vendor - Admin Sakura')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.verification.index') }}" class="text-xs text-slate-500 hover:text-slate-800">&larr; Kembali ke Daftar Validasi Vendor</a>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mt-2">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">{{ $vendor->brand_name }}</h1>
                <p class="text-sm text-slate-500">Pemilik: {{ $vendor->user->name }} ({{ $vendor->user->email }})</p>
            </div>
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase
                {{ $vendor->isApproved() ? 'bg-green-100 text-green-800' : ($vendor->isPending() ? 'bg-amber-100 text-amber-800' : ($vendor->isRejected() ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-600')) }}">
                Status: {{ $vendor->verification_status->value }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                <h2 class="font-bold text-slate-800 mb-4">Profil Perusahaan & Rekening</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-xs text-slate-400">Nama Perusahaan</dt><dd class="font-semibold">{{ $vendor->brand_name }}</dd></div>
                    <div><dt class="text-xs text-slate-400">WhatsApp Bisnis</dt><dd class="font-semibold">{{ $vendor->business_whatsapp ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">NIB</dt><dd class="font-semibold">{{ $vendor->nib ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">NPWP</dt><dd class="font-semibold">{{ $vendor->npwp ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Bank</dt><dd class="font-semibold">{{ $vendor->bank_name ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">No. Rekening</dt><dd class="font-semibold">{{ $vendor->bank_account_number ?? '-' }} ({{ $vendor->bank_account_holder ?? '-' }})</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-slate-400">Alamat</dt><dd class="font-semibold">{{ $vendor->address ?? '-' }}</dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                <h2 class="font-bold text-slate-800 mb-4">Riwayat Pengajuan & Dokumen</h2>
                @forelse($vendor->verifications as $verification)
                    <div class="border border-slate-200 rounded-xl p-4 mb-4 last:mb-0">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-xs font-bold uppercase text-slate-700">Pengajuan #{{ $verification->id }} ({{ $verification->status->value }})</span>
                            <span class="text-xs text-slate-400">{{ $verification->submitted_at?->format('d M Y H:i') ?? $verification->created_at->format('d M Y H:i') }}</span>
                        </div>
                        @if($verification->rejection_reason)
                            <p class="text-xs text-red-600 bg-red-50 p-2 rounded mb-3">Alasan tolak: {{ $verification->rejection_reason }}</p>
                        @endif
                        <div class="space-y-2">
                            @foreach($verification->details as $detail)
                                <div class="flex items-center justify-between text-sm bg-slate-50 px-3 py-2 rounded-lg">
                                    <span>{{ $detail->document?->name ?? 'Dokumen' }}</span>
                                    <a href="{{ route('admin.verification.document', ['vendor' => $vendor->id, 'type' => $detail->id]) }}" target="_blank" class="text-xs font-semibold text-brown hover:underline">Lihat Dokumen</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Belum ada riwayat pengajuan verifikasi.</p>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                <h2 class="font-bold text-slate-800 mb-4">Keputusan Verifikasi</h2>

                <form action="{{ route('admin.verification.approve', $vendor->id) }}" method="POST" class="mb-6">
                    @csrf
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2.5 px-4 rounded-xl text-sm transition-colors">
                        Setujui Vendor (Approve)
                    </button>
                </form>

                <form action="{{ route('admin.verification.reject', $vendor->id) }}" method="POST" class="space-y-3 pt-4 border-t border-slate-100">
                    @csrf
                    <label class="text-xs font-semibold text-red-600 block">Tolak dengan Alasan</label>
                    <textarea name="rejection_reason" rows="3" required class="w-full bg-red-50 border border-red-200 rounded-xl px-3 py-2 text-sm" placeholder="Jelaskan dokumen yang perlu diperbaiki..."></textarea>
                    <button type="submit" class="w-full bg-white text-red-600 border border-red-300 hover:bg-red-50 font-medium py-2.5 px-4 rounded-xl text-sm transition-colors">
                        Tolak Pengajuan (Reject)
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
