@extends('layouts.admin')

@section('title', 'Laporan Review - Admin Sakura')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Laporan Review Pelanggan</h1>
        <p class="text-slate-500 text-sm mt-1">Tinjau laporan ulasan dan sembunyikan review yang melanggar ketentuan.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Review</th>
                    <th class="px-5 py-3">Pelapor & Alasan</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($reports as $report)
                <tr>
                    <td class="px-5 py-4">
                        <p class="font-semibold text-slate-800">★ {{ $report->review->rating }}/5 — {{ $report->review->vendorProfile->brand_name }}</p>
                        <p>"{{ $report->review->comment }}"</p>
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-semibold">{{ $report->reporter->name }}</p>
                        <p class="text-red-600">{{ $report->reason }}</p>
                    </td>
                    <td class="px-5 py-4 uppercase font-bold">{{ $report->status }}</td>
                    <td class="px-5 py-4 text-right space-x-2">
                        @if($report->status === 'pending')
                            <form method="POST" action="{{ route('admin.reviews.reports.resolve', $report) }}" class="inline">
                                @csrf
                                <input type="hidden" name="action" value="hide">
                                <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded-lg font-medium">Sembunyikan Review</button>
                            </form>
                            <form method="POST" action="{{ route('admin.reviews.reports.resolve', $report) }}" class="inline">
                                @csrf
                                <input type="hidden" name="action" value="dismiss">
                                <button type="submit" class="bg-white border border-slate-300 text-slate-700 px-3 py-1.5 rounded-lg font-medium">Abaikan</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada laporan review.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
