@extends('layouts.admin')

@section('title', 'Takedown Paket - Admin Sakura')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Moderasi Paket (Takedown Saja)</h1>
        <p class="text-slate-500 text-sm mt-1">Admin hanya dapat menonaktifkan (takedown) atau memulihkan paket yang melanggar ketentuan.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4">Paket</th>
                    <th class="px-6 py-4">Vendor</th>
                    <th class="px-6 py-4">Harga Dasar</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($packages as $package)
                <tr>
                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $package->name }}</td>
                    <td class="px-6 py-4">{{ $package->vendor->brand_name ?? '-' }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($package->base_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if($package->is_taken_down)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Taken Down</span>
                            <p class="text-[11px] text-red-600 mt-1">{{ $package->takedown_reason }}</p>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($package->is_taken_down)
                            <form method="POST" action="{{ route('admin.packages.restore', $package) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium">Pulihkan</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.packages.takedown', $package) }}" class="inline-flex items-center gap-2">
                                @csrf
                                <input type="text" name="takedown_reason" required placeholder="Alasan takedown" class="border border-slate-200 rounded-lg px-2.5 py-1 text-xs">
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium">Takedown</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada paket vendor.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
