@extends('layouts.public')

@section('title', 'Kalkulator Paket - Sakura')

@section('content')
<div class="max-w-6xl mx-auto px-4 lg:px-8 py-10 space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-1">Perencanaan Dana</p>
            <h1 class="font-serif text-3xl text-darkbrown">Kalkulator Alokasi Anggaran Pernikahan</h1>
            <p class="text-sm text-muted mt-1">Hitung distribusi dana otomatis, lalu lihat paket yang paling cocok dengan rencana Anda.</p>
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
        $checkedFocus = (array) old('focus', $latestResult['focus'] ?? $latestLog->focus_json ?? []);
        $focusLabelMap = [
            'venue' => 'Venue / Gedung',
            'catering' => 'Katering',
            'decoration' => 'Dekorasi',
            'documentation' => 'Dokumentasi',
            'other' => 'Lain-lain',
        ];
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
                <div>
                    <label class="text-xs font-semibold text-darkbrown block mb-1">Kota (Opsional)</label>
                    <select name="city" class="w-full bg-white rounded-xl px-4 py-2.5 text-sm border border-gray-200">
                        <option value="">Semua kota</option>
                        @foreach($cities as $cityOption)
                            <option value="{{ $cityOption }}" {{ old('city', $latestLog->city ?? '') === $cityOption ? 'selected' : '' }}>{{ $cityOption }}</option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-muted mt-1">Paket dari kota yang dipilih didahulukan.</p>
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
        <div id="hasil" class="lg:col-span-7 scroll-mt-24 bg-white rounded-3xl p-6 border border-gray-100 shadow-sm space-y-5">
            @if($latestResult && $latestLog)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                    <div>
                        <p class="text-xs text-muted uppercase font-semibold">Hasil Simulasi ({{ strtoupper($latestResult['venue_type']) }} • {{ $latestResult['guest_count'] }} Tamu{{ !empty($latestResult['city']) ? ' • ' . $latestResult['city'] : '' }})</p>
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

                <!-- Fitur A: Rekomendasi Paket -->
                <div class="pt-5 border-t border-gray-100">
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <h3 class="font-serif text-xl text-darkbrown">Rekomendasi Paket untuk Anda</h3>
                        @if($recommendationView['recommendations']->isNotEmpty())
                            <span class="text-[10px] font-semibold bg-cream text-brown px-2.5 py-1 rounded-full">{{ $recommendationView['recommendations']->count() }} paket teratas</span>
                        @endif
                    </div>

                    @if($recommendationView['recommendations']->isNotEmpty())
                        <div class="grid grid-cols-1 gap-3">
                            @foreach($recommendationView['recommendations'] as $rec)
                                @php $pkg = $rec['package']; @endphp
                                <article class="border border-gray-100 rounded-2xl overflow-hidden bg-white shadow-xs">
                                    <div class="flex flex-col sm:flex-row">
                                        <div class="sm:w-40 h-32 sm:h-auto bg-cream shrink-0 relative">
                                            @if($pkg->coverThumbnailUrl())
                                                <img src="{{ $pkg->coverThumbnailUrl() }}" alt="{{ $pkg->name }}" loading="lazy" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-3xl text-brown/40">🌸</div>
                                            @endif
                                            <span class="absolute top-2 left-2 bg-darkbrown text-white text-[10px] font-bold px-2 py-0.5 rounded-full">Cocok {{ $rec['score'] }}%</span>
                                        </div>
                                        <div class="flex-1 p-4 space-y-2">
                                            <div>
                                                <p class="text-[10px] text-muted uppercase font-semibold">{{ $pkg->vendor->brand_name ?? 'Vendor Sakura' }}</p>
                                                <h4 class="font-serif text-lg text-darkbrown leading-tight">{{ $pkg->name }}</h4>
                                            </div>
                                            <div class="flex flex-wrap justify-between gap-2 text-xs">
                                                <div>
                                                    <p class="text-[10px] text-muted">Harga mulai dari</p>
                                                    <p class="font-bold text-darkbrown">Rp {{ number_format($pkg->base_price, 0, ',', '.') }}</p>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-[10px] text-muted">Kapasitas</p>
                                                    <p class="font-semibold text-darkbrown">{{ $pkg->capacity_min ?? $pkg->guest_capacity }}–{{ $pkg->capacity_max ?? $pkg->guest_capacity }} tamu</p>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-[10px] text-muted">Rating</p>
                                                    <p class="font-semibold text-amber-600">★ {{ number_format($pkg->vendor->rating ?? 0, 1) }} <span class="text-muted font-normal">({{ $pkg->vendor->review_count ?? 0 }})</span></p>
                                                </div>
                                            </div>
                                            <p class="text-[11px] bg-cream text-darkbrown rounded-lg px-2.5 py-1.5">{{ $rec['reason'] }}</p>
                                            <div class="flex flex-wrap gap-1.5 pt-1">
                                                <a href="{{ route('pelanggan.paket.show', $pkg) }}" class="bg-brown hover:bg-darkbrown text-white text-[10px] font-semibold px-2.5 py-1.5 rounded-lg">Lihat Detail</a>
                                                <a href="{{ route('pelanggan.paket.show', $pkg) }}#konsultasi" class="bg-cream hover:bg-peach text-darkbrown text-[10px] font-semibold px-2.5 py-1.5 rounded-lg border border-peach">Ajukan Konsultasi</a>
                                                <a href="{{ route('pelanggan.pembanding', ['package_a' => $pkg->id]) }}" class="bg-white hover:bg-cream text-darkbrown text-[10px] font-semibold px-2.5 py-1.5 rounded-lg border border-gray-200">Bandingkan</a>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        <p class="text-[10px] text-muted mt-2">Harga final disepakati saat konsultasi.</p>
                    @else
                        <div class="bg-cream/70 border border-peach rounded-2xl p-4 space-y-3">
                            <p class="text-sm font-semibold text-darkbrown">Belum ada paket yang pas dengan kriteria ini.</p>
                            @if(!empty($recommendationView['suggestions']))
                                <ul class="text-xs text-darkbrown space-y-1 list-disc pl-5">
                                    @foreach($recommendationView['suggestions'] as $suggestion)
                                        <li>{{ $suggestion }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        @if($recommendationView['near_misses']->isNotEmpty())
                            <div class="mt-4">
                                <p class="text-xs font-semibold text-darkbrown mb-2">Paket yang mendekati kriteria:</p>
                                <div class="grid grid-cols-1 gap-3">
                                    @foreach($recommendationView['near_misses'] as $rec)
                                        @php $pkg = $rec['package']; @endphp
                                        <article class="border border-dashed border-amber-200 rounded-2xl overflow-hidden bg-amber-50/40">
                                            <div class="flex flex-col sm:flex-row">
                                                <div class="sm:w-32 h-24 sm:h-auto bg-cream shrink-0 relative">
                                                    @if($pkg->coverThumbnailUrl())
                                                        <img src="{{ $pkg->coverThumbnailUrl() }}" alt="{{ $pkg->name }}" loading="lazy" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center text-2xl text-brown/40">🌸</div>
                                                    @endif
                                                    <span class="absolute top-2 left-2 bg-amber-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">Mendekati</span>
                                                </div>
                                                <div class="flex-1 p-3.5 space-y-1.5">
                                                    <p class="text-[10px] text-muted uppercase font-semibold">{{ $pkg->vendor->brand_name ?? 'Vendor Sakura' }}</p>
                                                    <h4 class="font-serif text-base text-darkbrown leading-tight">{{ $pkg->name }}</h4>
                                                    <p class="text-[11px] text-amber-800">{{ $rec['reason'] }}</p>
                                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                                        <span class="font-bold text-darkbrown">Rp {{ number_format($pkg->base_price, 0, ',', '.') }}</span>
                                                        <span class="text-muted">• {{ $pkg->capacity_min ?? $pkg->guest_capacity }}–{{ $pkg->capacity_max ?? $pkg->guest_capacity }} tamu</span>
                                                        <a href="{{ route('pelanggan.paket.show', $pkg) }}" class="ml-auto text-brown font-semibold hover:underline">Lihat Detail →</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                                <p class="text-[10px] text-muted mt-2">Harga final disepakati saat konsultasi.</p>
                            </div>
                        @endif
                    @endif
                </div>
            @else
                <div class="text-center py-12 text-sm text-muted">
                    Isi budget, tipe tempat, dan jumlah tamu di sebelah kiri untuk melihat alokasi dana otomatis.
                </div>
            @endif
        </div>
    </div>

    @if($logs->total() > 0)
        <div id="riwayat" class="scroll-mt-24 bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <h3 class="font-serif text-xl text-darkbrown">Riwayat Perhitungan Anda</h3>
                <p class="text-xs text-muted">Menampilkan {{ $logs->firstItem() }}-{{ $logs->lastItem() }} dari {{ $logs->total() }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-cream text-darkbrown">
                        <tr>
                            <th class="px-4 py-2.5">Waktu</th>
                            <th class="px-4 py-2.5">Budget</th>
                            <th class="px-4 py-2.5">Tipe</th>
                            <th class="px-4 py-2.5">Tamu</th>
                            <th class="px-4 py-2.5">Fokus</th>
                            <th class="px-4 py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($logs as $item)
                        <tr>
                            <td class="px-4 py-2.5 whitespace-nowrap">{{ $item->updated_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-2.5 font-semibold">Rp {{ number_format($item->budget, 0, ',', '.') }}</td>
                            <td class="px-4 py-2.5 uppercase">{{ $item->venue_type }}{{ $item->city ? ' • ' . $item->city : '' }}</td>
                            <td class="px-4 py-2.5">{{ $item->guest_count }}</td>
                            <td class="px-4 py-2.5">
                                @php $itemFocus = (array) ($item->focus_json ?? []); @endphp
                                @if(empty($itemFocus))
                                    <span class="text-muted">-</span>
                                @else
                                    {{ collect($itemFocus)->map(fn ($key) => $focusLabelMap[$key] ?? $key)->implode(', ') }}
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-right whitespace-nowrap">
                                <a href="{{ route('pelanggan.kalkulator.show', $item) }}#hasil" class="text-brown font-semibold hover:underline">Lihat</a>
                                <span class="text-gray-300 mx-1">|</span>
                                <a href="{{ route('pelanggan.kalkulator.pdf', $item) }}" class="text-brown font-semibold hover:underline">PDF</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($logs->lastPage() > 1)
                <div class="flex flex-wrap items-center justify-between gap-2 mt-4 pt-4 border-t border-gray-100">
                    <a href="{{ $logs->onFirstPage() ? '#' : $logs->previousPageUrl() . '#riwayat' }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold border {{ $logs->onFirstPage() ? 'text-gray-300 border-gray-100 cursor-not-allowed' : 'text-darkbrown border-gray-200 hover:bg-cream' }}">
                        Sebelumnya
                    </a>

                    <div class="flex items-center gap-1">
                        @for($page = 1; $page <= $logs->lastPage(); $page++)
                            <a href="{{ $logs->url($page) }}#riwayat"
                               class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-semibold {{ $page === $logs->currentPage() ? 'bg-brown text-white' : 'bg-white border border-gray-200 text-darkbrown hover:bg-cream' }}">
                                {{ $page }}
                            </a>
                        @endfor
                    </div>

                    <a href="{{ $logs->hasMorePages() ? $logs->nextPageUrl() . '#riwayat' : '#' }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold border {{ $logs->hasMorePages() ? 'text-darkbrown border-gray-200 hover:bg-cream' : 'text-gray-300 border-gray-100 cursor-not-allowed' }}">
                        Berikutnya
                    </a>
                </div>
            @endif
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

@if(session('calculated_log_id'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var target = document.getElementById('hasil');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
</script>
@endif
@endsection
