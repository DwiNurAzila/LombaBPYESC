@extends('layouts.admin')

@section('title', 'Pusat Sengketa - Admin Sakura')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Pusat Sengketa Transaksi</h1>
        <p class="text-slate-500 text-sm mt-1">Tinjau sengketa beserta riwayat chat, rincian biaya terkunci, dan bukti transfer.</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Transaksi</th>
                    <th class="px-5 py-3">Judul Sengketa</th>
                    <th class="px-5 py-3">Pelapor</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($disputes as $dispute)
                <tr>
                    <td class="px-5 py-4 font-mono">{{ $dispute->transaction->transaction_code }}</td>
                    <td class="px-5 py-4 font-semibold text-slate-800">{{ $dispute->title }}</td>
                    <td class="px-5 py-4">{{ $dispute->opener->name }}</td>
                    <td class="px-5 py-4 uppercase font-bold">{{ $dispute->status }}</td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('admin.disputes.show', $dispute) }}" class="bg-slate-900 text-white px-3 py-1.5 rounded-lg">Periksa & Putuskan</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada sengketa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
