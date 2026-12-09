@extends('layouts.admin')

@section('title', 'Moderasi & Takedown Paket - Admin Sakura')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Moderasi & Takedown Paket</h1>
        <p class="text-slate-500 text-sm mt-1">Beri peringatan, tinjau banding vendor, takedown paket, atau pulihkan paket. Batas rating buruk saat ini: <strong>{{ $badRatingThreshold }}</strong>.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                <tr>
                    <th class="px-5 py-4">Paket</th>
                    <th class="px-5 py-4">Vendor & Rating</th>
                    <th class="px-5 py-4">Status & Riwayat</th>
                    <th class="px-5 py-4 text-right">Aksi Moderasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($packages as $package)
                @php
                    $isLowRating = ($package->vendor->review_count ?? 0) > 0 && ($package->vendor->rating ?? 5) < $badRatingThreshold;
                @endphp
                <tr>
                    <td class="px-5 py-4">
                        <p class="font-semibold text-slate-800">{{ $package->name }}</p>
                        <p class="text-xs text-slate-400">Rp {{ number_format($package->base_price, 0, ',', '.') }}</p>
                    </td>
                    <td class="px-5 py-4 text-xs">
                        <p class="font-semibold">{{ $package->vendor->brand_name ?? '-' }}</p>
                        <p class="{{ $isLowRating ? 'text-red-600 font-bold' : 'text-amber-600' }}">★ {{ number_format($package->vendor->rating ?? 0, 1) }} {{ $isLowRating ? '(Di bawah batas)' : '' }}</p>
                    </td>
                    <td class="px-5 py-4 text-xs space-y-1">
                        @if($package->is_taken_down)
                            <span class="px-2.5 py-0.5 rounded-full font-semibold bg-red-100 text-red-700">Taken Down</span>
                            <p class="text-red-600">{{ $package->takedown_reason }}</p>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full font-semibold bg-green-100 text-green-700">{{ ucfirst($package->status) }}</span>
                        @endif
                        @foreach($package->takedowns->take(2) as $log)
                            <p class="text-[11px] text-slate-500">• [{{ $log->action_type }}] {{ $log->vendor_appeal ?: $log->reason }}</p>
                        @endforeach
                    </td>
                    <td class="px-5 py-4 text-right space-y-2">
                        @if($package->is_taken_down)
                            <form method="POST" action="{{ route('admin.packages.restore', $package) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium">Pulihkan</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.packages.warn', $package) }}" class="flex justify-end gap-1">
                                @csrf
                                <input type="text" name="reason" required placeholder="Alasan peringatan" class="border border-slate-200 rounded-lg px-2 py-1 text-xs">
                                <button type="submit" class="bg-amber-600 text-white px-3 py-1 rounded-lg text-xs font-medium">Peringatan</button>
                            </form>
                            <form method="POST" action="{{ route('admin.packages.takedown', $package) }}" class="flex justify-end gap-1">
                                @csrf
                                <input type="text" name="takedown_reason" required placeholder="Alasan takedown" class="border border-slate-200 rounded-lg px-2 py-1 text-xs">
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-lg text-xs font-medium">Takedown</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada paket.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
