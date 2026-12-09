@extends('layouts.public')

@section('title', 'Kalkulator Paket - Sakura')

@section('content')
<div class="max-w-6xl mx-auto px-4 lg:px-8 py-10 space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-1">Perencanaan Dana</p>
            <h1 class="font-serif text-3xl text-darkbrown">Kalkulator Alokasi Anggaran Pernikahan</h1>
            <p class="text-sm text-muted mt-1">Hitung distribusi dana otomatis sesuai tipe tempat (indoor/outdoor) dan jumlah tamu.</p>
        </div>
        @if(!$hasActivePlan)
            <a href="{{ route('plans.index') }}" class="inline-flex items-center gap-2 bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold px-4 py-2.5 rounded-xl">
                🔒 Simulasi Tak Terbatas & Analisis AI (Fitur Plus — Terkunci)
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl text-sm">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl text-sm">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @php
        $selectedVenue = old('venue_type', $latestLog->venue_type ?? 'indoor');
        $posIndoor = $config['allocations']['indoor'] ?? [];
        $posOutdoor = $config['allocations']['outdoor'] ?? [];
        unset($posIndoor['other'], $posOutdoor['other']);
        $checkedFocus = (array) old('focus', $latestResult['focus'] ?? []);
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Form Input -->
        <div class="lg:col-span-5 bg-cream rounded-3xl p-6 border border-peach h-fit">
            <h2 class="font-serif text-xl text-darkbrown mb-4">Input Rencana Acara</h2>
            <form method="POST" action="{{ route('pelanggan.kalkulator.calculate') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Total Budget (Rp)</label>
                    <input type="number" name="budget" value="{{ old('budget', $latestLog->budget ?? 100000000) }}" min="1000000" step="500000" required class="w-full bg-white rounded-xl px-4 py-2.5 text-sm border border-gray-200">
                </div>
                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Tipe Tempat</label>
                    <select name="venue_type" id="venue_type" required class="w-full bg-white rounded-xl px-4 py-2.5 text-sm border border-gray-200">
                        <option value="indoor" {{ $selectedVenue === 'indoor' ? 'selected' : '' }}>Indoor (Gedung / Ballroom)</option>
                        <option value="outdoor" {{ $selectedVenue === 'outdoor' ? 'selected' : '' }}>Outdoor (Garden / Pantai)</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Jumlah Tamu (Orang)</label>
                    <input type="number" name="guest_count" value="{{ old('guest_count', $latestLog->guest_count ?? 300) }}" min="1" max="5000" required class="w-full bg-white rounded-xl px-4 py-2.5 text-sm border border-gray-200">
                </div>

                <!-- Fokus Dana -->
                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Dana ingin difokuskan ke mana?</label>
                    <p class="text-[11px] text-muted mb-2">Pilih satu atau lebih. Bagian yang dipilih mendapat porsi lebih besar.</p>

                    <div id="focus-indoor" class="flex flex-wrap gap-2" style="{{ $selectedVenue === 'indoor' ? '' : 'display:none' }}">
                        @foreach($posIndoor as $key => $meta)
                            <label class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-2 text-xs border border-gray-200 cursor-pointer">
                                <input type="checkbox" name="focus[]" value="{{ $key }}" class="focus-cb" {{ in_array($key, $checkedFocus, true) ? 'checked' : '' }} {{ $selectedVenue === 'indoor' ? '' : 'disabled' }}>
                                <span>{{ $meta['label'] }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div id="focus-outdoor" class="flex flex-wrap gap-2" style="{{ $selectedVenue === 'outdoor' ? '' : 'display:none' }}">
                        @foreach($posOutdoor as $key => $meta)
                            <label class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-2 text-xs border border-gray-200 cursor-pointer">
                                <input type="checkbox" name="focus[]" value="{{ $key }}" class="focus-cb" {{ in_array($key, $checkedFocus, true) ? 'checked' : '' }} {{ $selectedVenue === 'outdoor' ? '' : 'disabled' }}>
                                <span>{{ $meta['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full bg-brown hover:bg-darkbrown text-white text-sm font-semibold py-3 rounded-xl transition-colors">
                    Hitung Alokasi Anggaran →
                </button>
            </form>
        </div>

        <!-- Output -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-gray-100 shadow-sm space-y-5">
            @if($latestResult && $latestLog)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                    <div>
                        <p class="text-xs text-muted uppercase font-semibold">Hasil Simulasi ({{ strtoupper($latestResult['venue_type']) }} • {{ $latestResult['guest_count'] }} Tamu)</p>
                        <p class="font-serif text-2xl text-darkbrown">Total: Rp {{ number_format($latestResult['budget'], 0, ',', '.') }}</p>
                        <p class="text-xs text-muted">Budget per tamu: <strong class="text-darkbrown">Rp {{ number_format($latestResult['budget_per_guest'], 0, ',', '.') }}</strong></p>
                    </div>
                    <a href="{{ route('pelanggan.kalkulator.pdf', $latestLog) }}" class="bg-darkbrown hover:bg-brown text-white text-xs font-semibold px-4 py-2.5 rounded-xl whitespace-nowrap text-center">
                        Download PDF
                    </a>
                </div>

                @if(!empty($latestResult['warning']))
                    <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-xl p-3 text-xs font-medium">
                        ⚠ {{ $latestResult['warning'] }}
                    </div>
                @endif

                <div class="space-y-3">
                    @foreach($latestResult['breakdown'] as $item)
                        <div class="bg-cream/60 rounded-xl p-3.5 border border-peach/60">
                            <div class="flex justify-between text-sm mb-1.5">
                                <span class="font-semibold text-darkbrown">
                                    {{ $item['label'] }} ({{ $item['percentage'] }}%)
                                    @if(!empty($item['is_focus']))
                                        <span class="ml-1 bg-brown text-white text-[10px] px-2 py-0.5 rounded-full">Fokus</span>
                                    @endif
                                </span>
                                <span class="font-bold text-darkbrown">Rp {{ number_format($item['amount'], 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-brown h-2 rounded-full" style="width: {{ $item['percentage'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 text-sm text-muted">
                    Isi budget, tipe tempat, dan jumlah tamu di sebelah kiri untuk melihat alokasi dana otomatis.
                </div>
            @endif
        </div>
    </div>

    @if($logs->isNotEmpty())
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <h3 class="font-serif text-xl text-darkbrown mb-4">Riwayat Perhitungan Anda</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-cream text-darkbrown">
                        <tr>
                            <th class="px-4 py-2.5">Waktu</th>
                            <th class="px-4 py-2.5">Budget</th>
                            <th class="px-4 py-2.5">Tipe</th>
                            <th class="px-4 py-2.5">Tamu</th>
                            <th class="px-4 py-2.5 text-right">PDF</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($logs as $item)
                        <tr>
                            <td class="px-4 py-2.5">{{ $item->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-2.5 font-semibold">Rp {{ number_format($item->budget, 0, ',', '.') }}</td>
                            <td class="px-4 py-2.5 uppercase">{{ $item->venue_type }}</td>
                            <td class="px-4 py-2.5">{{ $item->guest_count }}</td>
                            <td class="px-4 py-2.5 text-right"><a href="{{ route('pelanggan.kalkulator.pdf', $item) }}" class="text-brown font-semibold hover:underline">PDF</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<script>
    // Tampilkan pilihan fokus sesuai tipe tempat; checkbox yang disembunyikan tidak ikut terkirim
    (function () {
        const select = document.getElementById('venue_type');
        const groups = {
            indoor: document.getElementById('focus-indoor'),
            outdoor: document.getElementById('focus-outdoor'),
        };
        function sync() {
            Object.keys(groups).forEach(function (type) {
                const show = select.value === type;
                groups[type].style.display = show ? '' : 'none';
                groups[type].querySelectorAll('.focus-cb').forEach(function (cb) {
                    cb.disabled = !show;
                    if (!show) cb.checked = false;
                });
            });
        }
        select.addEventListener('change', sync);
        sync();
    })();
</script>
@endsection