@extends('layouts.public')

@section('title', 'Pembanding Paket - Sakura')

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10 space-y-8">
    <div>
        <p class="text-[10px] font-bold tracking-widest text-brown uppercase mb-1">Perbandingan Cerdas</p>
        <h1 class="font-serif text-3xl text-darkbrown">Pembanding 2 Paket & Rekomendasi</h1>
        <p class="text-sm text-muted mt-1">Pilih dua paket untuk membandingkan harga, kapasitas, fasilitas, timeline, kelebihan & kekurangan, serta skor kecocokan.</p>
    </div>

    <form method="GET" action="{{ route('pelanggan.pembanding') }}" class="bg-cream rounded-2xl p-5 border border-peach grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div class="lg:col-span-2">
            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Paket A</label>
            <select name="package_a" class="w-full bg-white rounded-xl px-3 py-2 text-xs border border-gray-200">
                @foreach($allPackages as $pkg)
                    <option value="{{ $pkg->id }}" {{ ($packageA?->id === $pkg->id) ? 'selected' : '' }}>{{ $pkg->name }} (Rp {{ number_format($pkg->base_price, 0, ',', '.') }})</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Paket B</label>
            <select name="package_b" class="w-full bg-white rounded-xl px-3 py-2 text-xs border border-gray-200">
                @foreach($allPackages as $pkg)
                    <option value="{{ $pkg->id }}" {{ ($packageB?->id === $pkg->id) ? 'selected' : '' }}>{{ $pkg->name }} (Rp {{ number_format($pkg->base_price, 0, ',', '.') }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Budget (Opsional)</label>
            <input type="number" name="budget" value="{{ $needs['budget'] ?? '' }}" placeholder="50000000" class="w-full bg-white rounded-xl px-3 py-2 text-xs border border-gray-200">
        </div>
        <div>
            <label class="text-[11px] font-semibold text-darkbrown block mb-1">Tamu / Tipe</label>
            <div class="flex gap-1">
                <input type="number" name="guest_count" value="{{ $needs['guest_count'] ?? '' }}" placeholder="Tamu" class="w-1/2 bg-white rounded-xl px-2 py-2 text-xs border border-gray-200">
                <select name="venue_type" class="w-1/2 bg-white rounded-xl px-2 py-2 text-xs border border-gray-200">
                    <option value="">Tipe</option>
                    <option value="indoor" {{ ($needs['venue_type'] ?? '') === 'indoor' ? 'selected' : '' }}>Indoor</option>
                    <option value="outdoor" {{ ($needs['venue_type'] ?? '') === 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                </select>
            </div>
        </div>
        <div class="lg:col-span-6 flex justify-end">
            <button type="submit" class="bg-brown hover:bg-darkbrown text-white text-xs font-semibold px-6 py-2.5 rounded-xl">Bandingkan Sekarang</button>
        </div>
    </form>

    @if($comparison)
        @php
            $a = $comparison['a'];
            $b = $comparison['b'];
            $recId = $comparison['recommended_id'];
        @endphp
        <div class="bg-white rounded-2xl border border-gray-200 overflow-x-auto shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-cream text-darkbrown border-b border-brown/10">
                    <tr>
                        <th class="px-5 py-4 w-1/5">Atribut</th>
                        <th class="px-5 py-4 w-2/5">
                            {{ $a['package']->name }}
                            @if($recId === $a['package']->id)
                                <span class="ml-2 bg-green-600 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">★ Rekomendasi</span>
                            @endif
                        </th>
                        <th class="px-5 py-4 w-2/5">
                            {{ $b['package']->name }}
                            @if($recId === $b['package']->id)
                                <span class="ml-2 bg-green-600 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">★ Rekomendasi</span>
                            @endif
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    <tr><td class="px-5 py-3 font-semibold">Vendor</td><td class="px-5 py-3">{{ $a['package']->vendor->brand_name }}</td><td class="px-5 py-3">{{ $b['package']->vendor->brand_name }}</td></tr>
                    <tr><td class="px-5 py-3 font-semibold">Harga Mulai Dari</td><td class="px-5 py-3 font-bold">Rp {{ number_format($a['package']->base_price, 0, ',', '.') }}</td><td class="px-5 py-3 font-bold">Rp {{ number_format($b['package']->base_price, 0, ',', '.') }}</td></tr>
                    <tr><td class="px-5 py-3 font-semibold">Kapasitas</td><td class="px-5 py-3">{{ $a['package']->guest_capacity }} Tamu</td><td class="px-5 py-3">{{ $b['package']->guest_capacity }} Tamu</td></tr>
                    <tr><td class="px-5 py-3 font-semibold">Tipe / Kota</td><td class="px-5 py-3 uppercase">{{ $a['package']->venue_type }} • {{ $a['package']->location }}</td><td class="px-5 py-3 uppercase">{{ $b['package']->venue_type }} • {{ $b['package']->location }}</td></tr>
                    <tr><td class="px-5 py-3 font-semibold">Rating</td><td class="px-5 py-3">★ {{ number_format($a['package']->vendor->rating ?? 0, 1) }}</td><td class="px-5 py-3">★ {{ number_format($b['package']->vendor->rating ?? 0, 1) }}</td></tr>
                    <tr>
                        <td class="px-5 py-3 font-semibold">Fasilitas</td>
                        <td class="px-5 py-3 space-y-1">
                            <div>Katering: {{ $a['package']->has_catering ? 'Include' : 'Exclude' }} • Dekorasi: {{ $a['package']->has_decoration ? 'Include' : 'Exclude' }} • Dokumentasi: {{ $a['package']->has_documentation ? 'Include' : 'Exclude' }}</div>
                            @foreach($a['package']->facilities as $f)<div>+ {{ $f->name }}</div>@endforeach
                        </td>
                        <td class="px-5 py-3 space-y-1">
                            <div>Katering: {{ $b['package']->has_catering ? 'Include' : 'Exclude' }} • Dekorasi: {{ $b['package']->has_decoration ? 'Include' : 'Exclude' }} • Dokumentasi: {{ $b['package']->has_documentation ? 'Include' : 'Exclude' }}</div>
                            @foreach($b['package']->facilities as $f)<div>+ {{ $f->name }}</div>@endforeach
                        </td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 font-semibold">Timeline</td>
                        <td class="px-5 py-3">@foreach($a['package']->timelines as $t)<div><strong>{{ $t->phase_title }}</strong>: {{ $t->activity }}</div>@endforeach</td>
                        <td class="px-5 py-3">@foreach($b['package']->timelines as $t)<div><strong>{{ $t->phase_title }}</strong>: {{ $t->activity }}</div>@endforeach</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 font-semibold text-green-700">Kelebihan</td>
                        <td class="px-5 py-3"><ul class="list-disc pl-4 space-y-0.5 text-green-700">@foreach($a['pros'] as $p)<li>{{ $p }}</li>@endforeach</ul></td>
                        <td class="px-5 py-3"><ul class="list-disc pl-4 space-y-0.5 text-green-700">@foreach($b['pros'] as $p)<li>{{ $p }}</li>@endforeach</ul></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 font-semibold text-red-600">Kekurangan</td>
                        <td class="px-5 py-3"><ul class="list-disc pl-4 space-y-0.5 text-red-600">@foreach($a['cons'] as $c)<li>{{ $c }}</li>@endforeach</ul></td>
                        <td class="px-5 py-3"><ul class="list-disc pl-4 space-y-0.5 text-red-600">@foreach($b['cons'] as $c)<li>{{ $c }}</li>@endforeach</ul></td>
                    </tr>
                    @if($a['has_needs'])
                    <tr>
                        <td class="px-5 py-3 font-semibold">Skor Kecocokan</td>
                        <td class="px-5 py-3">
                            <strong class="text-base text-darkbrown">{{ $a['score'] }} / 4</strong>
                            <ul class="text-[11px] text-muted mt-1">@foreach($a['score_reasons'] as $r)<li>{{ $r }}</li>@endforeach</ul>
                        </td>
                        <td class="px-5 py-3">
                            <strong class="text-base text-darkbrown">{{ $b['score'] }} / 4</strong>
                            <ul class="text-[11px] text-muted mt-1">@foreach($b['score_reasons'] as $r)<li>{{ $r }}</li>@endforeach</ul>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-cream rounded-2xl p-8 text-center text-sm text-muted">Minimal diperlukan 2 paket aktif untuk dibandingkan.</div>
    @endif
</div>
@endsection
