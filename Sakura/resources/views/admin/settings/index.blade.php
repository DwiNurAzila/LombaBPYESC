@extends('layouts.admin')

@section('title', 'Pengaturan Sistem - Admin Sakura')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Pengaturan Sistem</h1>
        <p class="text-slate-500 text-sm mt-1">Atur batas minimum DP, batas rating buruk, durasi held, masa tenggang, dan konfirmasi 2 arah.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm max-w-2xl">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4 text-sm">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Minimum DP (%)</label>
                    <input type="number" name="min_dp_percentage" value="{{ $settings['min_dp_percentage'] }}" min="10" max="80" required class="w-full border border-slate-200 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Batas Rating Buruk</label>
                    <input type="number" step="0.1" name="bad_rating_threshold" value="{{ $settings['bad_rating_threshold'] }}" min="1" max="5" required class="w-full border border-slate-200 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Durasi Held Kalender (Hari)</label>
                    <input type="number" name="held_expiry_days" value="{{ $settings['held_expiry_days'] }}" min="1" max="30" required class="w-full border border-slate-200 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Batas Respons Vendor (Jam)</label>
                    <input type="number" name="vendor_response_hours" value="{{ $settings['vendor_response_hours'] }}" min="12" max="168" required class="w-full border border-slate-200 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Masa Tenggang Overdue (Hari)</label>
                    <input type="number" name="grace_period_days" value="{{ $settings['grace_period_days'] }}" min="1" max="14" required class="w-full border border-slate-200 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Kuota Paket Gratis Vendor</label>
                    <input type="number" name="free_package_quota" value="{{ $settings['free_package_quota'] }}" min="1" max="100" required class="w-full border border-slate-200 rounded-lg px-3 py-2">
                </div>
                <div class="sm:col-span-2">
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Konfirmasi Acara Selesai 2 Arah Sebelum Review</label>
                    <select name="two_way_completion_required" class="w-full border border-slate-200 rounded-lg px-3 py-2">
                        <option value="0" {{ $settings['two_way_completion_required'] === '0' ? 'selected' : '' }}>Tidak Wajib (Sesuai MVP)</option>
                        <option value="1" {{ $settings['two_way_completion_required'] === '1' ? 'selected' : '' }}>Wajib (Vendor + Pelanggan)</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-medium px-6 py-2.5 rounded-lg">Simpan Pengaturan</button>
        </form>
    </div>
@endsection
