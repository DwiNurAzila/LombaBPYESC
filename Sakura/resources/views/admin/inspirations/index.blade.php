@extends('layouts.admin')

@section('title', 'Manajemen Konten Inspirasi - Admin Sakura')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Manajemen Konten Inspirasi</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola konsep inspirasi pernikahan lengkap dengan palet warna, highlight info, urutan prosesi, daftar perlengkapan/ubarampe, dan foto ber-watermark.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 text-sm">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah Inspirasi + Palet Warna + Detail Prosesi -->
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm h-fit">
            <h2 class="font-bold text-slate-800 mb-4">Tambah Inspirasi Baru</h2>
            <form method="POST" action="{{ route('admin.inspirations.store') }}" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Judul Konsep <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Siraman Hangat Berpadu Wangi Kanthil" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Tema Utama <span class="text-red-500">*</span></label>
                        <input type="text" name="theme" value="{{ old('theme') }}" required placeholder="Tradisional Klasik" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Asal / Wilayah</label>
                        <input type="text" name="origin_label" value="{{ old('origin_label') }}" placeholder="Yogyakarta & Solo" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Sub-Label / Kategori</label>
                    <input type="text" name="category_label" value="{{ old('category_label') }}" placeholder="Tradisi Keraton Mataram" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                </div>

                <!-- Color Palette CRUD Section -->
                <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-200 space-y-2.5">
                    <label class="text-xs font-semibold text-slate-800 block">Palet Suasana &amp; Warna</label>
                    <select id="create-palette-preset" class="w-full border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs bg-white">
                        <option value="">-- Pilih Preset Palet (atau isi manual) --</option>
                        @foreach($palettePresets as $presetName => $colors)
                            <option value="{{ $presetName }}" data-colors='@json($colors)'>{{ $presetName }}</option>
                        @endforeach
                    </select>
                    <input type="text" id="create-palette-name" name="palette_name" value="{{ old('palette_name', 'Earthy Warm Brown & Terracotta') }}" placeholder="Nama Palet Suasana" class="w-full border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs bg-white">
                    <div class="grid grid-cols-3 gap-2">
                        @php $defaultCreateColors = old('color_palette', ['#6F533D', '#A76D52', '#E5CBB8']); @endphp
                        @for($c = 0; $c < 3; $c++)
                            <label class="flex items-center gap-1.5 bg-white border border-slate-200 rounded-lg px-2 py-1 text-[11px] text-slate-600">
                                <input type="color" name="color_palette[{{ $c }}]" value="{{ $defaultCreateColors[$c] ?? '#6F533D' }}" class="create-color-picker w-6 h-6 rounded border-0 cursor-pointer bg-transparent p-0">
                                <span class="truncate">Warna {{ $c + 1 }}</span>
                            </label>
                        @endfor
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Kurator / Vendor</label>
                        <input type="text" name="curator_name" value="{{ old('curator_name') }}" placeholder="Sekar Jagad WO" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Estimasi Biaya</label>
                        <input type="text" name="estimated_budget" value="{{ old('estimated_budget') }}" placeholder="Rp 15jt - 24jt" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Deskripsi Narasi <span class="text-red-500">*</span></label>
                    <textarea name="content" rows="3" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">{{ old('content') }}</textarea>
                </div>

                <!-- Collapsible Detail Prosesi & Perlengkapan -->
                <details class="bg-slate-50 rounded-xl p-3.5 border border-slate-200">
                    <summary class="text-xs font-semibold text-slate-800 cursor-pointer">Detail Halaman Konsep (4 Info, Urutan Prosesi, Perlengkapan)</summary>
                    <div class="mt-3 space-y-4">
                        <div>
                            <p class="text-[11px] font-bold uppercase text-slate-600 mb-1.5">4 Kotak Info Utama</p>
                            <div class="space-y-1.5">
                                @for($h = 0; $h < 4; $h++)
                                    <div class="grid grid-cols-2 gap-1.5">
                                        <input type="text" name="info_highlights[{{ $h }}][label]" placeholder="Label (mis: DURASI RITUAL)" class="border border-slate-200 rounded px-2 py-1 text-xs bg-white">
                                        <input type="text" name="info_highlights[{{ $h }}][value]" placeholder="Nilai (mis: ± 90 Menit)" class="border border-slate-200 rounded px-2 py-1 text-xs bg-white">
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <p class="text-[11px] font-bold uppercase text-slate-600">Urutan Prosesi / Tahapan</p>
                                <button type="button" onclick="addRitualStepRow('create-ritual-steps')" class="text-[11px] font-semibold text-blue-600 hover:underline">+ Tambah Tahap</button>
                            </div>
                            <div id="create-ritual-steps" class="space-y-2"></div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <p class="text-[11px] font-bold uppercase text-slate-600">Ubarampe &amp; Perlengkapan</p>
                                <button type="button" onclick="addEquipmentRow('create-equipment-items')" class="text-[11px] font-semibold text-blue-600 hover:underline">+ Tambah Item</button>
                            </div>
                            <div id="create-equipment-items" class="space-y-2"></div>
                        </div>
                    </div>
                </details>

                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Status</label>
                    <select name="status" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                        <option value="published" @selected(old('status', 'published') === 'published')>Published</option>
                        <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                    </select>
                </div>

                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Foto (Otomatis Watermark)</label>
                    <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple class="w-full text-xs">
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium py-2.5 rounded-lg transition-colors">+ Simpan Inspirasi</button>
            </form>
        </div>

        <!-- Tabel Daftar Inspirasi -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">Konsep &amp; Detail</th>
                        <th class="px-5 py-3">Palet Warna</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($inspirations as $item)
                    @php
                        $colors = $item->paletteColors();
                        $itemPayload = [
                            'action' => route('admin.inspirations.update', $item),
                            'title' => $item->title,
                            'theme' => $item->theme,
                            'category_label' => $item->category_label ?? '',
                            'origin_label' => $item->origin_label ?? '',
                            'palette_name' => $item->palette_name ?? '',
                            'color_palette' => $colors,
                            'curator_name' => $item->curator_name ?? '',
                            'estimated_budget' => $item->estimated_budget ?? '',
                            'info_highlights' => $item->info_highlights ?? [],
                            'ritual_steps' => $item->ritual_steps ?? [],
                            'equipment_items' => $item->equipment_items ?? [],
                            'content' => $item->content,
                            'status' => $item->status,
                        ];
                    @endphp
                    <tr>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if($item->coverUrl())
                                    <img src="{{ $item->coverUrl() }}" alt="{{ $item->title }}" class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0">
                                @endif
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $item->title }}</p>
                                    <p class="text-xs text-slate-400">
                                        {{ $item->theme }} • {{ $item->images->count() }} foto
                                        @if(count($item->ritualStepsList()) > 0) • {{ count($item->ritualStepsList()) }} prosesi @endif
                                        @if(count($item->equipmentItemsList()) > 0) • {{ count($item->equipmentItemsList()) }} perlengkapan @endif
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-1.5 mb-1">
                                @foreach($colors as $hex)
                                    <span class="w-4 h-4 rounded-full border border-slate-300 shadow-2xs" style="background-color: {{ $hex }}" title="{{ $hex }}"></span>
                                @endforeach
                            </div>
                            <p class="text-[11px] text-slate-500">{{ $item->palette_name ?? 'Default' }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $item->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-800' }}">{{ $item->status }}</span>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                            <button type="button"
                                    onclick='openEditInspirationModal(@json($itemPayload))'
                                    class="text-xs font-semibold text-blue-600 hover:underline">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('admin.inspirations.update', $item) }}" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="title" value="{{ $item->title }}">
                                <input type="hidden" name="theme" value="{{ $item->theme }}">
                                <input type="hidden" name="category_label" value="{{ $item->category_label }}">
                                <input type="hidden" name="palette_name" value="{{ $item->palette_name }}">
                                @foreach($colors as $hex)
                                    <input type="hidden" name="color_palette[]" value="{{ $hex }}">
                                @endforeach
                                <input type="hidden" name="curator_name" value="{{ $item->curator_name }}">
                                <input type="hidden" name="estimated_budget" value="{{ $item->estimated_budget }}">
                                <input type="hidden" name="content" value="{{ $item->content }}">
                                <input type="hidden" name="status" value="{{ $item->status === 'published' ? 'draft' : 'published' }}">
                                <button type="submit" class="text-xs text-slate-700 hover:underline">{{ $item->status === 'published' ? 'Draft' : 'Publish' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.inspirations.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus inspirasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada inspirasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit Inspirasi Lengkap -->
    <div id="edit-inspiration-modal" class="fixed inset-0 z-50 hidden bg-slate-950/60 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-3xl w-full p-6 shadow-xl border border-slate-200 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">Edit Konten, Palet Warna &amp; Detail Prosesi</h3>
                <button type="button" onclick="closeEditInspirationModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none">&times;</button>
            </div>
            <form id="edit-inspiration-form" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="detail_sections_submitted" value="1">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="md:col-span-2">
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Judul Konsep <span class="text-red-500">*</span></label>
                        <input type="text" id="edit-insp-title" name="title" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Tema Utama <span class="text-red-500">*</span></label>
                        <input type="text" id="edit-insp-theme" name="theme" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Sub-Label / Kategori</label>
                        <input type="text" id="edit-insp-category" name="category_label" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Asal / Wilayah Tradisi</label>
                        <input type="text" id="edit-insp-origin" name="origin_label" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Kurator / Vendor</label>
                        <input type="text" id="edit-insp-curator" name="curator_name" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Estimasi Biaya</label>
                        <input type="text" id="edit-insp-budget" name="estimated_budget" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Status</label>
                        <select id="edit-insp-status" name="status" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                </div>

                <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-200 space-y-2.5">
                    <label class="text-xs font-semibold text-slate-800 block">Palet Suasana &amp; Warna</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <select id="edit-palette-preset" class="border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs bg-white">
                            <option value="">-- Terapkan Preset Palet --</option>
                            @foreach($palettePresets as $presetName => $colors)
                                <option value="{{ $presetName }}" data-colors='@json($colors)'>{{ $presetName }}</option>
                            @endforeach
                        </select>
                        <input type="text" id="edit-insp-palette-name" name="palette_name" placeholder="Nama Palet Suasana" class="border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs bg-white">
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        @for($c = 0; $c < 3; $c++)
                            <label class="flex items-center gap-1.5 bg-white border border-slate-200 rounded-lg px-2 py-1 text-[11px] text-slate-600">
                                <input type="color" id="edit-insp-color-{{ $c }}" name="color_palette[{{ $c }}]" value="#6F533D" class="w-6 h-6 rounded border-0 cursor-pointer p-0">
                                <span>Warna {{ $c + 1 }}</span>
                            </label>
                        @endfor
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Deskripsi Narasi <span class="text-red-500">*</span></label>
                    <textarea id="edit-insp-content" name="content" rows="3" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm"></textarea>
                </div>

                <!-- 4 Kotak Info Utama -->
                <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-200">
                    <p class="text-xs font-semibold text-slate-800 mb-2">4 Kotak Info Utama (Hero Detail)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @for($h = 0; $h < 4; $h++)
                            <div class="grid grid-cols-2 gap-1.5">
                                <input type="text" id="edit-hl-label-{{ $h }}" name="info_highlights[{{ $h }}][label]" placeholder="Label" class="border border-slate-200 rounded px-2.5 py-1.5 text-xs bg-white">
                                <input type="text" id="edit-hl-value-{{ $h }}" name="info_highlights[{{ $h }}][value]" placeholder="Nilai" class="border border-slate-200 rounded px-2.5 py-1.5 text-xs bg-white">
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Urutan Prosesi -->
                <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-200">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-xs font-semibold text-slate-800">Urutan Prosesi / Tahapan</p>
                        <button type="button" onclick="addRitualStepRow('edit-ritual-steps')" class="text-xs font-semibold text-blue-600 hover:underline">+ Tambah Tahap</button>
                    </div>
                    <div id="edit-ritual-steps" class="space-y-2"></div>
                </div>

                <!-- Perlengkapan & Ubarampe -->
                <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-200">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-xs font-semibold text-slate-800">Ubarampe &amp; Perlengkapan</p>
                        <button type="button" onclick="addEquipmentRow('edit-equipment-items')" class="text-xs font-semibold text-blue-600 hover:underline">+ Tambah Item</button>
                    </div>
                    <div id="edit-equipment-items" class="space-y-2"></div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-slate-700 block mb-1">Tambah Foto Baru (Opsional, Otomatis Watermark)</label>
                    <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple class="w-full text-xs">
                </div>

                <div class="pt-3 flex justify-end gap-2">
                    <button type="button" onclick="closeEditInspirationModal()" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function escapeAttr(val) {
        return String(val || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function addRitualStepRow(containerId, item) {
        var container = document.getElementById(containerId);
        if (!container) return;
        var idx = container.children.length;
        item = item || {};
        var wrapper = document.createElement('div');
        wrapper.className = 'bg-white border border-slate-200 rounded-lg p-2.5 space-y-1.5';
        wrapper.innerHTML =
            '<div class="grid grid-cols-2 gap-1.5">' +
                '<input type="text" name="ritual_steps[' + idx + '][phase_label]" value="' + escapeAttr(item.phase_label) + '" placeholder="Fase (mis: TAHAP AWAL • 15 MENIT)" class="border border-slate-200 rounded px-2 py-1 text-xs">' +
                '<input type="text" name="ritual_steps[' + idx + '][title]" value="' + escapeAttr(item.title) + '" placeholder="Judul Tahap" class="border border-slate-200 rounded px-2 py-1 text-xs">' +
            '</div>' +
            '<textarea name="ritual_steps[' + idx + '][description]" rows="2" placeholder="Deskripsi prosesi" class="w-full border border-slate-200 rounded px-2 py-1 text-xs">' + escapeAttr(item.description) + '</textarea>' +
            '<div class="flex items-center gap-2">' +
                '<input type="text" name="ritual_steps[' + idx + '][meaning]" value="' + escapeAttr(item.meaning) + '" placeholder="Makna filosofis / catatan" class="flex-1 border border-slate-200 rounded px-2 py-1 text-xs">' +
                '<label class="flex items-center gap-1 text-[11px] text-slate-600 shrink-0"><input type="checkbox" name="ritual_steps[' + idx + '][is_highlighted]" value="1" ' + (item.is_highlighted ? 'checked' : '') + '> Sorot</label>' +
                '<button type="button" onclick="this.closest(\'div.bg-white\').remove()" class="text-[11px] text-rose-600 hover:underline">Hapus</button>' +
            '</div>';
        container.appendChild(wrapper);
    }

    function addEquipmentRow(containerId, item) {
        var container = document.getElementById(containerId);
        if (!container) return;
        var idx = container.children.length;
        item = item || {};
        var wrapper = document.createElement('div');
        wrapper.className = 'bg-white border border-slate-200 rounded-lg p-2.5 space-y-1.5';
        wrapper.innerHTML =
            '<div class="grid grid-cols-2 gap-1.5">' +
                '<input type="text" name="equipment_items[' + idx + '][title]" value="' + escapeAttr(item.title) + '" placeholder="Nama Perlengkapan" class="border border-slate-200 rounded px-2 py-1 text-xs">' +
                '<input type="text" name="equipment_items[' + idx + '][status_label]" value="' + escapeAttr(item.status_label) + '" placeholder="Status (mis: TERSEDIA PAKET)" class="border border-slate-200 rounded px-2 py-1 text-xs">' +
            '</div>' +
            '<div class="flex items-center gap-2">' +
                '<input type="text" name="equipment_items[' + idx + '][description]" value="' + escapeAttr(item.description) + '" placeholder="Deskripsi singkat perlengkapan" class="flex-1 border border-slate-200 rounded px-2 py-1 text-xs">' +
                '<button type="button" onclick="this.closest(\'div.bg-white\').remove()" class="text-[11px] text-rose-600 hover:underline">Hapus</button>' +
            '</div>';
        container.appendChild(wrapper);
    }

    function bindPresetSelector(selectId, nameInputId, pickerSelector) {
        var sel = document.getElementById(selectId);
        var nameInput = document.getElementById(nameInputId);
        if (!sel) return;
        sel.addEventListener('change', function () {
            var opt = sel.options[sel.selectedIndex];
            if (!opt || !opt.value) return;
            if (nameInput) nameInput.value = opt.value;
            try {
                var colors = JSON.parse(opt.getAttribute('data-colors') || '[]');
                document.querySelectorAll(pickerSelector).forEach(function (picker, i) {
                    if (colors[i]) picker.value = colors[i];
                });
            } catch (e) {}
        });
    }

    function openEditInspirationModal(data) {
        document.getElementById('edit-inspiration-form').action = data.action;
        document.getElementById('edit-insp-title').value = data.title || '';
        document.getElementById('edit-insp-theme').value = data.theme || '';
        document.getElementById('edit-insp-category').value = data.category_label || '';
        document.getElementById('edit-insp-origin').value = data.origin_label || '';
        document.getElementById('edit-insp-palette-name').value = data.palette_name || '';
        document.getElementById('edit-insp-curator').value = data.curator_name || '';
        document.getElementById('edit-insp-budget').value = data.estimated_budget || '';
        document.getElementById('edit-insp-content').value = data.content || '';
        document.getElementById('edit-insp-status').value = data.status || 'published';

        for (var i = 0; i < 3; i++) {
            var picker = document.getElementById('edit-insp-color-' + i);
            if (picker) picker.value = (data.color_palette && data.color_palette[i]) ? data.color_palette[i] : '#6F533D';
        }

        var highlights = Array.isArray(data.info_highlights) ? data.info_highlights : [];
        for (var h = 0; h < 4; h++) {
            document.getElementById('edit-hl-label-' + h).value = (highlights[h] && highlights[h].label) ? highlights[h].label : '';
            document.getElementById('edit-hl-value-' + h).value = (highlights[h] && highlights[h].value) ? highlights[h].value : '';
        }

        var ritualBox = document.getElementById('edit-ritual-steps');
        ritualBox.innerHTML = '';
        (Array.isArray(data.ritual_steps) ? data.ritual_steps : []).forEach(function (step) {
            addRitualStepRow('edit-ritual-steps', step);
        });

        var eqBox = document.getElementById('edit-equipment-items');
        eqBox.innerHTML = '';
        (Array.isArray(data.equipment_items) ? data.equipment_items : []).forEach(function (eq) {
            addEquipmentRow('edit-equipment-items', eq);
        });

        document.getElementById('edit-inspiration-modal').classList.remove('hidden');
    }

    function closeEditInspirationModal() {
        document.getElementById('edit-inspiration-modal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', function () {
        bindPresetSelector('create-palette-preset', 'create-palette-name', '.create-color-picker');
        bindPresetSelector('edit-palette-preset', 'edit-insp-palette-name', '[id^="edit-insp-color-"]');
    });
    </script>
@endsection
