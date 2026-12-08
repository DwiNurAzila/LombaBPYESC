@extends('layouts.admin')

@section('title', 'Pengaturan Maintenance - Admin Sakura')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-800">Pengaturan Maintenance</h1>
        <p class="text-slate-500 text-sm mt-1">Aktifkan mode perbaikan untuk menutup akses sementara bagi user atau vendor.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Form Aktivasi -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Aktifkan Mode Maintenance</h2>
                
                <form action="{{ route('admin.maintenance.store') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Target Maintenance <span class="text-red-500">*</span></label>
                        <select name="target" required class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-slate-400 focus:border-slate-400">
                            <option value="" disabled selected>Pilih target...</option>
                            <option value="user">Hanya Pengantin (User)</option>
                            <option value="vendor">Hanya Vendor WO</option>
                            <option value="all">Semua (User & Vendor)</option>
                        </select>
                        @error('target') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Alasan Maintenance <span class="text-red-500">*</span></label>
                        <textarea name="reason" rows="3" required placeholder="Contoh: Pembaruan sistem pembayaran dan optimalisasi server." class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-slate-400 focus:border-slate-400"></textarea>
                        @error('reason') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Estimasi Selesai (Opsional)</label>
                        <input type="datetime-local" name="estimated_end" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-slate-400 focus:border-slate-400">
                        @error('estimated_end') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-medium py-2.5 px-6 rounded-lg transition-all text-sm shadow-sm">
                            Aktifkan Maintenance
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Status & Tombol Matikan -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sticky top-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Status Saat Ini</h2>
                
                @if($activeMaintenance)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></span>
                            <span class="text-sm font-bold text-red-700">Sedang Maintenance</span>
                        </div>
                        <p class="text-xs text-red-600 mb-2">Target: <strong>{{ strtoupper($activeMaintenance->target) }}</strong></p>
                        <p class="text-xs text-red-600">Alasan: {{ $activeMaintenance->reason }}</p>
                        @if($activeMaintenance->estimated_end)
                            <p class="text-xs text-red-600 mt-1">Estimasi: {{ $activeMaintenance->estimated_end->format('d M Y, H:i') }}</p>
                        @endif
                    </div>

                    <form action="{{ route('admin.maintenance.stop') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 px-4 rounded-lg transition-all text-sm shadow-sm">
                            Matikan Maintenance
                        </button>
                    </form>
                @else
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                        <div class="flex items-center justify-center gap-2 mb-1">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-sm font-bold text-green-700">Sistem Normal</span>
                        </div>
                        <p class="text-xs text-green-600">Semua halaman dapat diakses oleh user dan vendor.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection