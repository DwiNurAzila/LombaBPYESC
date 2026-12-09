@extends('layouts.admin')

@section('title', 'Manajemen Konten Inspirasi - Admin Sakura')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Manajemen Konten Inspirasi</h1>
        <p class="text-slate-500 text-sm mt-1">Tambah, ubah status (draft/published), dan kelola galeri tema pernikahan. Foto otomatis diberi watermark SAKURA.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm h-fit">
            <h2 class="font-bold text-slate-800 mb-4">Tambah Inspirasi Baru</h2>
            <form method="POST" action="{{ route('admin.inspirations.store') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Judul</label>
                    <input type="text" name="title" required placeholder="Contoh: Taman Bunga Pastel Modern" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Tema</label>
                    <input type="text" name="theme" required placeholder="Jawa Klasik / Garden / Minimalis" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Konten / Deskripsi</label>
                    <textarea name="content" rows="4" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Status</label>
                    <select name="status" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Foto (Otomatis Watermark)</label>
                    <input type="file" name="images[]" accept="image/*" multiple class="w-full text-xs">
                </div>
                <button type="submit" class="w-full bg-slate-900 text-white text-sm font-medium py-2.5 rounded-lg">+ Simpan Inspirasi</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Judul & Tema</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($inspirations as $item)
                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-slate-800">{{ $item->title }}</p>
                            <p class="text-xs text-slate-400">{{ $item->theme }} • {{ $item->images->count() }} foto</p>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $item->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-800' }}">{{ $item->status }}</span>
                        </td>
                        <td class="px-5 py-4 text-right space-x-2">
                            <form method="POST" action="{{ route('admin.inspirations.update', $item) }}" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="title" value="{{ $item->title }}">
                                <input type="hidden" name="theme" value="{{ $item->theme }}">
                                <input type="hidden" name="content" value="{{ $item->content }}">
                                <input type="hidden" name="status" value="{{ $item->status === 'published' ? 'draft' : 'published' }}">
                                <button type="submit" class="text-xs text-slate-700 underline">{{ $item->status === 'published' ? 'Jadikan Draft' : 'Publish' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.inspirations.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus inspirasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-5 py-8 text-center text-slate-400">Belum ada inspirasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
