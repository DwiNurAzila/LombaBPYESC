<?php

namespace App\Http\Controllers;

use App\Models\Inspiration;
use App\Services\ImageWatermarkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminInspirationController extends Controller
{
    public function index()
    {
        $inspirations = Inspiration::with(['images', 'creator'])->latest()->get();
        $palettePresets = Inspiration::palettePresets();

        return view('admin.inspirations.index', compact('inspirations', 'palettePresets'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateInspiration($request);

        DB::transaction(function () use ($request, $validated) {
            $baseSlug = Str::slug($validated['title']);
            $slug = $baseSlug ?: 'inspirasi';
            $i = 1;
            while (Inspiration::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$i}";
                $i++;
            }

            $inspiration = Inspiration::create([
                'created_by' => auth()->id(),
                'title' => $validated['title'],
                'slug' => $slug,
                'theme' => $validated['theme'],
                'category_label' => $validated['category_label'] ?? null,
                'origin_label' => $validated['origin_label'] ?? null,
                'palette_name' => $validated['palette_name'] ?? null,
                'color_palette' => $this->resolveColorPalette($validated),
                'curator_name' => $validated['curator_name'] ?? null,
                'estimated_budget' => $validated['estimated_budget'] ?? null,
                'info_highlights' => $this->sanitizeHighlights($request->input('info_highlights', [])),
                'ritual_steps' => $this->sanitizeRitualSteps($request->input('ritual_steps', [])),
                'equipment_items' => $this->sanitizeEquipmentItems($request->input('equipment_items', [])),
                'content' => $validated['content'],
                'status' => $validated['status'],
            ]);

            $this->storeImages($request, $inspiration);
        });

        return back()->with('success', 'Konten inspirasi, palet warna & detail prosesi berhasil ditambahkan.');
    }

    public function update(Request $request, Inspiration $inspiration)
    {
        $validated = $this->validateInspiration($request);

        DB::transaction(function () use ($request, $inspiration, $validated) {
            $data = [
                'title' => $validated['title'],
                'theme' => $validated['theme'],
                'category_label' => $validated['category_label'] ?? null,
                'origin_label' => $validated['origin_label'] ?? $inspiration->origin_label,
                'palette_name' => $validated['palette_name'] ?? null,
                'color_palette' => $this->resolveColorPalette($validated, $inspiration->color_palette),
                'curator_name' => $validated['curator_name'] ?? null,
                'estimated_budget' => $validated['estimated_budget'] ?? null,
                'content' => $validated['content'],
                'status' => $validated['status'],
            ];

            if ($request->boolean('detail_sections_submitted') || $request->has('info_highlights')) {
                $data['info_highlights'] = $this->sanitizeHighlights($request->input('info_highlights', []));
            }
            if ($request->boolean('detail_sections_submitted') || $request->has('ritual_steps')) {
                $data['ritual_steps'] = $this->sanitizeRitualSteps($request->input('ritual_steps', []));
            }
            if ($request->boolean('detail_sections_submitted') || $request->has('equipment_items')) {
                $data['equipment_items'] = $this->sanitizeEquipmentItems($request->input('equipment_items', []));
            }

            $inspiration->update($data);

            $this->storeImages($request, $inspiration);
        });

        return back()->with('success', 'Konten inspirasi berhasil diperbarui.');
    }

    public function destroy(Inspiration $inspiration)
    {
        foreach ($inspiration->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        $inspiration->delete();

        return back()->with('success', 'Konten inspirasi berhasil dihapus.');
    }

    private function validateInspiration(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'theme' => 'required|string|max:100',
            'category_label' => 'nullable|string|max:120',
            'origin_label' => 'nullable|string|max:120',
            'palette_name' => 'nullable|string|max:120',
            'color_palette' => 'nullable|array|max:5',
            'color_palette.*' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'curator_name' => 'nullable|string|max:120',
            'estimated_budget' => 'nullable|string|max:120',
            'info_highlights' => 'nullable|array|max:6',
            'info_highlights.*.label' => 'nullable|string|max:60',
            'info_highlights.*.value' => 'nullable|string|max:100',
            'ritual_steps' => 'nullable|array|max:12',
            'ritual_steps.*.phase_label' => 'nullable|string|max:80',
            'ritual_steps.*.title' => 'nullable|string|max:120',
            'ritual_steps.*.description' => 'nullable|string|max:600',
            'ritual_steps.*.meaning' => 'nullable|string|max:400',
            'ritual_steps.*.is_highlighted' => 'nullable|boolean',
            'equipment_items' => 'nullable|array|max:15',
            'equipment_items.*.title' => 'nullable|string|max:120',
            'equipment_items.*.description' => 'nullable|string|max:400',
            'equipment_items.*.status_label' => 'nullable|string|max:80',
            'content' => 'required|string',
            'status' => 'required|in:draft,pending,published',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'color_palette.*.regex' => 'Kode warna palet harus berformat hex (contoh: #6F533D).',
        ]);
    }

    private function sanitizeHighlights(mixed $rows): ?array
    {
        if (!is_array($rows)) {
            return null;
        }

        $clean = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $label = trim((string) ($row['label'] ?? ''));
            $value = trim((string) ($row['value'] ?? ''));
            if ($label !== '' && $value !== '') {
                $clean[] = ['label' => $label, 'value' => $value];
            }
        }

        return !empty($clean) ? $clean : null;
    }

    private function sanitizeRitualSteps(mixed $rows): ?array
    {
        if (!is_array($rows)) {
            return null;
        }

        $clean = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $title = trim((string) ($row['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $clean[] = [
                'phase_label' => trim((string) ($row['phase_label'] ?? '')) ?: 'TAHAP PROSESI',
                'title' => $title,
                'description' => trim((string) ($row['description'] ?? '')),
                'meaning' => trim((string) ($row['meaning'] ?? '')),
                'is_highlighted' => filter_var($row['is_highlighted'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
        }

        return !empty($clean) ? $clean : null;
    }

    private function sanitizeEquipmentItems(mixed $rows): ?array
    {
        if (!is_array($rows)) {
            return null;
        }

        $clean = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $title = trim((string) ($row['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $clean[] = [
                'title' => $title,
                'description' => trim((string) ($row['description'] ?? '')),
                'status_label' => trim((string) ($row['status_label'] ?? '')) ?: 'TERSEDIA PAKET',
            ];
        }

        return !empty($clean) ? $clean : null;
    }

    private function resolveColorPalette(array $validated, ?array $fallback = null): ?array
    {
        $colors = array_values(array_filter(
            $validated['color_palette'] ?? [],
            fn ($hex) => is_string($hex) && preg_match('/^#[0-9A-Fa-f]{6}$/', $hex)
        ));

        if (!empty($colors)) {
            return $colors;
        }

        $paletteName = $validated['palette_name'] ?? null;
        if ($paletteName && isset(Inspiration::palettePresets()[$paletteName])) {
            return Inspiration::palettePresets()[$paletteName];
        }

        return $fallback;
    }

    private function storeImages(Request $request, Inspiration $inspiration): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        $hasCover = $inspiration->images()->where('is_cover', true)->exists();
        $nextOrder = ((int) $inspiration->images()->max('sort_order')) + 1;

        foreach ($request->file('images') as $idx => $file) {
            if (!$file) {
                continue;
            }
            $path = ImageWatermarkService::storeWithWatermark($file, 'inspirations', 'SAKURA');
            $isCover = !$hasCover && $idx === 0;
            if ($isCover) {
                $hasCover = true;
            }

            $inspiration->images()->create([
                'image_path' => $path,
                'is_cover' => $isCover,
                'sort_order' => $nextOrder++,
            ]);
        }
    }
}
