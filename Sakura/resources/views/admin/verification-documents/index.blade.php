@extends('layouts.admin')

@section('title', 'Dokumen Wajib Verifikasi - Admin Sakura')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Daftar Dokumen Wajib Verifikasi</h1>
        <p class="text-slate-500 text-sm mt-1">Atur dokumen yang harus diunggah vendor pada halaman Validasi Perusahaan tanpa perlu mengubah kode.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah Dokumen -->
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm h-fit">
            <h2 class="font-bold text-slate-800 mb-4">Tambah Dokumen Baru</h2>
            <form method="POST" action="{{ route('admin.documents.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Nama Dokumen <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: SIUP / Akta Pendirian" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Keterangan untuk Vendor</label>
                    <textarea name="description" rows="2" placeholder="Petunjuk unggah dokumen..." class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Batas Ukuran (KB, 2048 - 5120)</label>
                    <input type="number" name="max_size_kb" value="5120" min="2048" max="5120" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox" name="is_required" value="1" checked class="rounded border-slate-300">
                        Wajib diisi
                    </label>
                    <label class="flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                        Aktif
                    </label>
                </div>
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium py-2.5 rounded-lg transition-colors">
                    + Tambah Dokumen
                </button>
            </form>
        </div>

        <!-- Tabel Dokumen -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Nama Dokumen</th>
                        <th class="px-5 py-3">Sifat</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Maks</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($documents as $doc)
                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-slate-800">{{ $doc->name }}</p>
                            <p class="text-xs text-slate-400">{{ $doc->description ?: $doc->slug }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs font-semibold">
                            {{ $doc->is_required ? 'Wajib' : 'Opsional' }}
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $doc->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $doc->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-xs">{{ number_format($doc->max_size_kb / 1024, 1) }} MB</td>
                        <td class="px-5 py-4 text-right space-x-2">
                            <form method="POST" action="{{ route('admin.documents.update', $doc) }}" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="name" value="{{ $doc->name }}">
                                <input type="hidden" name="description" value="{{ $doc->description }}">
                                <input type="hidden" name="max_size_kb" value="{{ $doc->max_size_kb }}">
                                <input type="hidden" name="is_required" value="{{ $doc->is_required ? 1 : 0 }}">
                                <input type="hidden" name="is_active" value="{{ $doc->is_active ? 0 : 1 }}">
                                <button type="submit" class="text-xs text-slate-600 hover:text-slate-900 underline">
                                    {{ $doc->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.documents.destroy', $doc) }}" class="inline" onsubmit="return confirm('Hapus dokumen ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada dokumen verifikasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
