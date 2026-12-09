@extends('layouts.admin')

@section('title', 'Monetisasi & Langganan - Admin Sakura')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Verifikasi Pembayaran Langganan</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola aktivasi paket berbayar untuk Vendor dan Pelanggan.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Pengguna</th>
                    <th class="px-5 py-3">Paket</th>
                    <th class="px-5 py-3">Nominal</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($payments as $pay)
                <tr>
                    <td class="px-5 py-4 font-semibold text-slate-800">{{ $pay->user->name }} ({{ $pay->user->role }})</td>
                    <td class="px-5 py-4">{{ $pay->subscription->plan->name }}</td>
                    <td class="px-5 py-4">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-4 uppercase font-bold">{{ $pay->status }}</td>
                    <td class="px-5 py-4 text-right space-x-2">
                        @if($pay->status === 'pending')
                            <form method="POST" action="{{ route('admin.subscriptions.verify', $pay) }}" class="inline">
                                @csrf
                                <input type="hidden" name="decision" value="verified">
                                <button type="submit" class="bg-green-600 text-white px-3 py-1.5 rounded-lg font-medium">Aktifkan</button>
                            </form>
                            <form method="POST" action="{{ route('admin.subscriptions.verify', $pay) }}" class="inline">
                                @csrf
                                <input type="hidden" name="decision" value="rejected">
                                <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded-lg font-medium">Tolak</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada pengajuan langganan berbayar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
