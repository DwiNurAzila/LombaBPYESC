<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cari Paket Wedding Organizer</title>
    <style>
        body { font-family: sans-serif; max-width: 900px; margin: 30px auto; padding: 0 16px; }
        .filters { border: 1px solid #ddd; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
        .row { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 12px; }
        .field { display: flex; flex-direction: column; font-size: 14px; flex: 1; min-width: 160px; }
        .field label { margin-bottom: 4px; color: #444; }
        input, select, button { padding: 8px; }
        .checks { display: flex; gap: 18px; flex-wrap: wrap; font-size: 14px; }
        button { background: #c2185b; color: #fff; border: 0; border-radius: 6px; cursor: pointer; padding: 10px 20px; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
        .price { font-weight: bold; color: #c2185b; }
        .muted { color: #666; font-size: 14px; }
        .badge { display: inline-block; background: #fce4ec; color: #880e4f; border-radius: 12px; padding: 2px 10px; font-size: 12px; margin-right: 4px; }
    </style>
</head>
<body>
    <h1>Cari Paket Wedding Organizer</h1>

    <form method="GET" action="{{ route('packages.search') }}" class="filters">
        <div class="row">
            <div class="field">
                <label>Budget maksimal (Rp)</label>
                <input type="number" name="budget" value="{{ request('budget') }}" required>
            </div>
            <div class="field">
                <label>Jumlah tamu</label>
                <input type="number" name="guest_count" value="{{ request('guest_count') }}">
            </div>
            <div class="field">
                <label>Lokasi</label>
                <select name="location">
                    <option value="">Semua lokasi</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc }}" @selected(request('location') === $loc)>{{ $loc }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
            <div class="field">
                <label>Indoor / Outdoor</label>
                <select name="venue_type">
                    <option value="">Semua</option>
                    @foreach ($venueTypes as $type)
                        <option value="{{ $type }}" @selected(request('venue_type') === $type)>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Tema</label>
                <select name="theme">
                    <option value="">Semua tema</option>
                    @foreach ($themes as $theme)
                        <option value="{{ $theme }}" @selected(request('theme') === $theme)>{{ ucfirst($theme) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Urutkan</label>
                <select name="sort">
                    <option value="termahal" @selected(request('sort') === 'termahal')>Harga tertinggi (paling lengkap)</option>
                    <option value="termurah" @selected(request('sort') === 'termurah')>Harga termurah</option>
                    <option value="kapasitas" @selected(request('sort') === 'kapasitas')>Kapasitas tamu terbesar</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="checks">
                <strong>Harus ada:</strong>
                <label><input type="checkbox" name="has_catering" value="1" @checked(request()->boolean('has_catering'))> Catering</label>
                <label><input type="checkbox" name="has_decoration" value="1" @checked(request()->boolean('has_decoration'))> Dekorasi</label>
                <label><input type="checkbox" name="has_documentation" value="1" @checked(request()->boolean('has_documentation'))> Dokumentasi</label>
            </div>
        </div>

        <button type="submit">Cari Paket</button>
    </form>

    @if ($packages !== null)
        <p>Ditemukan <strong>{{ $packages->count() }}</strong> paket.</p>

        @forelse ($packages as $package)
            <div class="card">
                <h3>{{ $package->name }}</h3>
                <div>
                    @if ($package->venue_type) <span class="badge">{{ ucfirst($package->venue_type) }}</span> @endif
                    @if ($package->theme) <span class="badge">Tema {{ ucfirst($package->theme) }}</span> @endif
                </div>
                <div class="muted" style="margin-top:6px;">
                    oleh {{ $package->vendor->brand_name ?? '-' }}
                    · {{ $package->location }}
                    · maks {{ $package->guest_capacity }} tamu
                    · {{ $package->duration_hours }} jam
                </div>
                <p class="price">Rp {{ number_format($package->base_price, 0, ',', '.') }}</p>
                <p>{{ $package->description }}</p>
                <div class="muted">
                    {{ $package->has_catering ? '✔' : '✘' }} Catering ·
                    {{ $package->has_decoration ? '✔' : '✘' }} Dekorasi ·
                    {{ $package->has_documentation ? '✔' : '✘' }} Dokumentasi
                </div>
            </div>
        @empty
            <p>Belum ada paket yang cocok. Coba naikkan budget atau kurangi filternya.</p>
        @endforelse
    @endif
</body>
</html>