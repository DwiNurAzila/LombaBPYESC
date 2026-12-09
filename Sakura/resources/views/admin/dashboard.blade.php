@extends('layouts.admin')

@section('title', 'Dashboard Admin - Sakura')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-800">Dashboard Admin</h1>
        <p class="text-slate-500 text-sm mt-1">Ringkasan vendor menunggu validasi, transaksi berjalan, dan total transaksi.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Vendor Pending</p>
            <p class="text-3xl font-bold text-amber-600 mt-2">{{ $stats['pending_vendors'] ?? 0 }}</p>
            <a href="{{ route('admin.verification.index', ['status' => 'pending']) }}" class="text-xs text-brown hover:underline mt-2 inline-block">Buka Validasi Vendor →</a>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Transaksi Berjalan</p>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['active_transactions'] ?? 0 }}</p>
            <a href="{{ route('admin.transactions.index', ['filter' => 'active']) }}" class="text-xs text-slate-500 hover:underline mt-2 inline-block">Lihat Transaksi Berjalan →</a>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Total Transaksi</p>
            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $stats['total_transactions'] ?? 0 }}</p>
            <a href="{{ route('admin.transactions.index') }}" class="text-xs text-slate-500 hover:underline mt-2 inline-block">Monitoring Transaksi →</a>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase">Vendor Approved</p>
            <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['approved_vendors'] ?? 0 }}</p>
            <a href="{{ route('admin.packages.index') }}" class="text-xs text-slate-500 hover:underline mt-2 inline-block">Kelola Takedown Paket →</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Daftar Dokumen Wajib</h2>
                <p class="text-sm text-slate-500 mt-1">Atur dokumen verifikasi vendor tanpa mengubah kode.</p>
            </div>
            <a href="{{ route('admin.documents.index') }}" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium px-4 py-2.5 rounded-lg whitespace-nowrap">Kelola Dokumen</a>
        </div>
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Riwayat Transaksi</h2>
                <p class="text-sm text-slate-500 mt-1">Lihat transaksi selesai, dibatalkan, dan kedaluwarsa.</p>
            </div>
            <a href="{{ route('admin.transactions.history') }}" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium px-4 py-2.5 rounded-lg whitespace-nowrap">Buka Riwayat</a>
        </div>
    </div>
@endsection
