@extends('layouts.admin')

@section('title', 'Audit Log - Admin Sakura')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Audit Log Aktivitas</h1>
        <p class="text-slate-500 text-sm mt-1">Catatan perubahan rincian biaya, pembayaran, status transaksi, takedown, dan pengaturan sistem.</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Nilai Lama</th>
                    <th class="px-4 py-3">Nilai Baru</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                <tr>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                    <td class="px-4 py-3">{{ $log->user?->email ?? 'System' }}</td>
                    <td class="px-4 py-3 font-mono font-semibold text-slate-800">{{ $log->action }}</td>
                    <td class="px-4 py-3 font-mono text-[11px]">{{ $log->old_values ? json_encode($log->old_values) : '-' }}</td>
                    <td class="px-4 py-3 font-mono text-[11px]">{{ $log->new_values ? json_encode($log->new_values) : '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada audit log tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
