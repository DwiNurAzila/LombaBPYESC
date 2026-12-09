@extends('layouts.vendor')

@section('title', 'Jadwal Pesanan - Sakura Vendor')

@section('content')
    <div class="mb-6">
        <h1 class="font-serif text-3xl text-darkbrown">Jadwal Pesanan</h1>
        <p class="text-sm text-muted mt-1">Daftar pesanan terkonfirmasi diurutkan berdasarkan tanggal acara.</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-cream text-darkbrown border-b border-brown/10">
                <tr>
                    <th class="px-5 py-4">Tanggal Acara</th>
                    <th class="px-5 py-4">Kode Transaksi</th>
                    <th class="px-5 py-4">Pelanggan</th>
                    <th class="px-5 py-4">Paket</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($schedules as $schedule)
                <tr>
                    <td class="px-5 py-4 font-bold text-darkbrown">{{ $schedule->event_date->format('d M Y') }}</td>
                    <td class="px-5 py-4 font-mono text-xs">{{ $schedule->transaction->transaction_code }}</td>
                    <td class="px-5 py-4">{{ $schedule->transaction->user->name }}</td>
                    <td class="px-5 py-4">{{ $schedule->transaction->package?->name ?? '-' }}</td>
                    <td class="px-5 py-4 uppercase text-xs font-semibold">{{ $schedule->status }}</td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('vendor.transactions.show', $schedule->transaction) }}" class="bg-brown hover:bg-darkbrown text-white text-xs px-4 py-2 rounded-lg">
                            Upload Dokumentasi / Kelola
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-muted">Belum ada jadwal pesanan terkonfirmasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
