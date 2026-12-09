@extends('layouts.vendor')

@section('title', 'Kalender Ketersediaan - Sakura Vendor')

@section('content')
    <div class="mb-6">
        <h1 class="font-serif text-3xl text-darkbrown">Kalender Ketersediaan Vendor</h1>
        <p class="text-sm text-muted mt-1">Kelola tanggal yang tersedia, ditahan (held), terisi (booked), atau diblokir manual.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm h-fit">
            <h2 class="font-serif text-xl text-darkbrown mb-4">Blokir Tanggal Manual</h2>
            <form method="POST" action="{{ route('vendor.calendar.block') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Tanggal</label>
                    <input type="date" name="date" min="{{ date('Y-m-d') }}" required class="w-full bg-cream rounded-xl px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Catatan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Misal: Libur internal tim" class="w-full bg-cream rounded-xl px-3 py-2.5 text-sm">
                </div>
                <button type="submit" class="w-full bg-brown hover:bg-darkbrown text-white text-xs font-semibold py-2.5 rounded-xl">Blokir Tanggal</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-cream text-darkbrown border-b border-brown/10">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Keterangan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    @forelse($availabilities as $av)
                        <tr>
                            <td class="px-5 py-3.5 font-bold text-darkbrown">{{ $av->date->format('d M Y') }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full font-bold uppercase
                                    {{ $av->status === 'booked' ? 'bg-blue-100 text-blue-700' : ($av->status === 'held' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                                    {{ $av->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                {{ $av->notes ?? '-' }}
                                @if($av->expires_at)
                                    <span class="block text-[10px] text-muted">Held s/d: {{ $av->expires_at->format('d M Y H:i') }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if($av->status !== 'booked')
                                    <form method="POST" action="{{ route('vendor.calendar.unblock', $av) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-brown font-semibold hover:underline">Buka Kembali</button>
                                    </form>
                                @else
                                    <span class="text-muted">Terkunci (Booked)</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-muted">Semua tanggal saat ini berstatus Available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
