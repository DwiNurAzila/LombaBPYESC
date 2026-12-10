<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePackageRequest;
use App\Http\Requests\UpdatePackageRequest;
use App\Enums\CostPos;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\PackageImage;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class VendorPackageController extends Controller
{
    public const MAX_IMAGES_PER_PACKAGE = 12;

    public function __construct(private ImageUploadService $imageUploader)
    {
    }

    public function index()
    {
        Gate::authorize('viewAny', Package::class);
        $vendor = auth()->user()->freshVendorProfile();
        $packages = $vendor->packages()
            ->with(['category', 'images', 'galleries'])
            ->latest()
            ->get();

        return view('vendor.packages.index', compact('packages'));
    }

    public function create()
    {
        Gate::authorize('create', Package::class);
        $categories = PackageCategory::orderBy('name')->get();

        return view('vendor.packages.create', compact('categories'));
    }

    public function store(StorePackageRequest $request)
    {
        Gate::authorize('create', Package::class);
        $vendor = auth()->user()->freshVendorProfile();

        $incomingCount = ($request->hasFile('cover_image') ? 1 : 0)
            + count(array_filter($request->file('gallery_images', [])));

        if ($incomingCount > self::MAX_IMAGES_PER_PACKAGE) {
            throw ValidationException::withMessages([
                'gallery_images' => 'Maksimal ' . self::MAX_IMAGES_PER_PACKAGE . ' foto per paket.',
            ]);
        }

        if ($request->status === 'active' && !$request->hasFile('cover_image')) {
            throw ValidationException::withMessages([
                'status' => 'Paket tidak dapat diaktifkan tanpa foto cover. Unggah foto cover atau simpan sebagai draft.',
            ]);
        }

        $uploadedFiles = [];

        try {
            DB::transaction(function () use ($request, $vendor, &$uploadedFiles) {
                $package = $vendor->packages()->create([
                    'package_category_id' => $request->package_category_id,
                    'name' => $request->name,
                    'description' => $request->description,
                    'excluded_items' => $request->excluded_items,
                    'base_price' => $request->base_price,
                    'guest_capacity' => $request->guest_capacity,
                    'duration_hours' => $request->duration_hours,
                    'location' => $request->location,
                    'venue_type' => $request->venue_type,
                    'status' => $request->status,
                    'has_catering' => $request->boolean('has_catering'),
                    'has_decoration' => $request->boolean('has_decoration'),
                    'has_documentation' => $request->boolean('has_documentation'),
                ] + $this->capacityPayload($request));

                $this->syncImages($request, $package, $uploadedFiles);
                $this->syncDetails($request, $package);
            });
        } catch (\Throwable $e) {
            foreach ($uploadedFiles as $pair) {
                $this->imageUploader->deletePair($pair['image_path'], $pair['thumbnail_path']);
            }
            throw $e;
        }

        return redirect()->route('vendor.packages.index')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Package $package)
    {
        Gate::authorize('update', $package);
        $package->load(['images', 'galleries', 'facilities', 'costBreakdowns', 'timelines']);
        $categories = PackageCategory::orderBy('name')->get();

        return view('vendor.packages.edit', compact('package', 'categories'));
    }

    public function update(UpdatePackageRequest $request, Package $package)
    {
        Gate::authorize('update', $package);

        $existingCount = $package->images()->count();
        $incomingCount = ($request->hasFile('cover_image') ? 1 : 0)
            + count(array_filter($request->file('gallery_images', [])));

        if (($existingCount + $incomingCount) > self::MAX_IMAGES_PER_PACKAGE) {
            throw ValidationException::withMessages([
                'gallery_images' => 'Maksimal ' . self::MAX_IMAGES_PER_PACKAGE . ' foto per paket (saat ini tersimpan ' . $existingCount . ' foto).',
            ]);
        }

        $uploadedFiles = [];

        try {
            DB::transaction(function () use ($request, $package, &$uploadedFiles) {
                $targetStatus = $package->is_taken_down ? 'takedown' : $request->status;

                $package->update([
                    'package_category_id' => $request->package_category_id,
                    'name' => $request->name,
                    'description' => $request->description,
                    'excluded_items' => $request->excluded_items,
                    'base_price' => $request->base_price,
                    'guest_capacity' => $request->guest_capacity,
                    'duration_hours' => $request->duration_hours,
                    'location' => $request->location,
                    'venue_type' => $request->venue_type,
                    'status' => $targetStatus,
                    'has_catering' => $request->boolean('has_catering'),
                    'has_decoration' => $request->boolean('has_decoration'),
                    'has_documentation' => $request->boolean('has_documentation'),
                ] + $this->capacityPayload($request));

                $this->applyExistingImageMetadata($request, $package);
                $this->syncImages($request, $package, $uploadedFiles);
                $this->syncDetails($request, $package);

                if ($targetStatus === 'active' && !$package->hasCoverImage()) {
                    throw ValidationException::withMessages([
                        'status' => 'Paket tidak dapat diaktifkan tanpa foto cover. Unggah atau pilih 1 foto cover terlebih dahulu.',
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($uploadedFiles as $pair) {
                $this->imageUploader->deletePair($pair['image_path'], $pair['thumbnail_path']);
            }
            throw $e;
        }

        return redirect()->route('vendor.packages.edit', $package)->with('success', 'Paket & galeri foto berhasil diperbarui.');
    }

    public function setCover(Package $package, PackageImage $image)
    {
        Gate::authorize('update', $package);

        if ($image->package_id !== $package->id) {
            abort(404);
        }

        DB::transaction(function () use ($package, $image) {
            $package->images()->update(['is_cover' => false]);
            $image->update(['is_cover' => true]);
        });

        return back()->with('success', 'Foto cover paket berhasil diperbarui.');
    }

    public function reorderImages(Request $request, Package $package)
    {
        Gate::authorize('update', $package);

        $validated = $request->validate([
            'orders' => 'required|array',
            'orders.*' => 'integer|min:0|max:999',
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|string|max:255',
        ]);

        foreach ($validated['orders'] as $imageId => $sortOrder) {
            $img = $package->images()->where('id', $imageId)->first();
            if ($img) {
                $img->update([
                    'sort_order' => (int) $sortOrder,
                    'caption' => array_key_exists($imageId, $validated['captions'] ?? [])
                        ? (trim((string) $validated['captions'][$imageId]) ?: null)
                        : $img->caption,
                ]);
            }
        }

        return back()->with('success', 'Urutan dan keterangan foto paket berhasil disimpan.');
    }

    public function destroyImage(Package $package, PackageImage $image)
    {
        Gate::authorize('update', $package);

        if ($image->package_id !== $package->id) {
            abort(404);
        }

        $wasCover = $image->is_cover;
        $this->imageUploader->deletePair($image->image_path, $image->thumbnail_url);
        $package->galleries()->where('file_path', $image->image_path)->delete();
        $image->delete();

        $note = 'Foto berhasil dihapus.';

        if ($wasCover) {
            $nextCover = $package->images()->orderBy('sort_order')->orderBy('id')->first();
            if ($nextCover) {
                $nextCover->update(['is_cover' => true]);
                $note = 'Foto cover dihapus. Foto urutan pertama otomatis dijadikan cover baru.';
            } elseif ($package->status === 'active') {
                $package->update(['status' => 'draft']);
                $note = 'Semua foto terhapus sehingga status paket diubah ke Draft hingga foto cover baru diunggah.';
            }
        }

        return back()->with('success', $note);
    }

    public function destroy(Package $package)
    {
        Gate::authorize('delete', $package);

        foreach ($package->images as $img) {
            $this->imageUploader->deletePair($img->image_path, $img->thumbnail_url);
        }
        foreach ($package->galleries as $gallery) {
            Storage::disk('public')->delete($gallery->file_path);
            $gallery->delete();
        }

        $package->delete();

        return redirect()->route('vendor.packages.index')->with('success', 'Paket berhasil dihapus.');
    }

    private function applyExistingImageMetadata(Request $request, Package $package): void
    {
        $existingMeta = $request->input('existing_images', []);
        if (is_array($existingMeta)) {
            foreach ($existingMeta as $imageId => $attrs) {
                $img = $package->images()->where('id', $imageId)->first();
                if (!$img || !is_array($attrs)) {
                    continue;
                }
                $img->update([
                    'sort_order' => max(0, (int) ($attrs['sort_order'] ?? $img->sort_order)),
                    'caption' => trim((string) ($attrs['caption'] ?? '')) ?: null,
                ]);
            }
        }

        if ($request->filled('selected_cover_id')) {
            $selected = $package->images()->where('id', (int) $request->selected_cover_id)->first();
            if ($selected) {
                $package->images()->update(['is_cover' => false]);
                $selected->update(['is_cover' => true]);
            }
        }
    }

    private function syncImages(Request $request, Package $package, array &$uploadedFiles): void
    {
        if ($request->hasFile('cover_image')) {
            $package->images()->update(['is_cover' => false]);
            $stored = $this->imageUploader->storeWithThumbnail(
                $request->file('cover_image'),
                "packages/{$package->id}",
                'cover_image'
            );
            $uploadedFiles[] = $stored;

            $package->images()->create([
                'image_path' => $stored['image_path'],
                'thumbnail_url' => $stored['thumbnail_path'],
                'caption' => trim((string) $request->input('cover_caption', '')) ?: null,
                'is_cover' => true,
                'sort_order' => 0,
            ]);
            $package->galleries()->create([
                'file_path' => $stored['image_path'],
                'type' => 'image',
            ]);
        }

        if ($request->hasFile('gallery_images')) {
            $nextOrder = ((int) $package->images()->max('sort_order')) + 1;
            $captions = $request->input('gallery_captions', []);

            foreach ($request->file('gallery_images') as $idx => $file) {
                if (!$file) {
                    continue;
                }

                $stored = $this->imageUploader->storeWithThumbnail(
                    $file,
                    "packages/{$package->id}",
                    "gallery_images.{$idx}"
                );
                $uploadedFiles[] = $stored;

                $package->images()->create([
                    'image_path' => $stored['image_path'],
                    'thumbnail_url' => $stored['thumbnail_path'],
                    'caption' => trim((string) ($captions[$idx] ?? '')) ?: null,
                    'is_cover' => false,
                    'sort_order' => $nextOrder++,
                ]);
                $package->galleries()->create([
                    'file_path' => $stored['image_path'],
                    'type' => 'image',
                ]);
            }
        }
    }

    private function capacityPayload(Request $request): array
    {
        $max = (int) ($request->input('capacity_max') ?: $request->input('guest_capacity'));
        $min = (int) ($request->input('capacity_min') ?: max(1, (int) floor($max * 0.6)));

        return [
            'capacity_min' => min($min, $max),
            'capacity_max' => $max,
        ];
    }

    private function normalizePosKey(?string $posKey): string
    {
        $allowed = array_map(fn (CostPos $pos) => $pos->value, CostPos::cases());

        return in_array($posKey, $allowed, true) ? $posKey : CostPos::LAINNYA->value;
    }

    private function syncDetails(Request $request, Package $package): void
    {
        if ($request->has('facilities')) {
            $package->facilities()->delete();
            $order = 0;
            foreach ($request->input('facilities', []) as $item) {
                $name = trim((string) ($item['name'] ?? ''));
                if ($name === '') {
                    continue;
                }
                $package->facilities()->create([
                    'name' => $name,
                    'detail' => trim((string) ($item['detail'] ?? '')) ?: null,
                    'sort_order' => $order++,
                ]);
            }
        }

        if ($request->has('cost_breakdowns')) {
            $package->costBreakdowns()->delete();
            $order = 0;
            foreach ($request->input('cost_breakdowns', []) as $item) {
                $itemName = trim((string) ($item['item_name'] ?? ''));
                if ($itemName === '') {
                    continue;
                }
                $package->costBreakdowns()->create([
                    'item_name' => $itemName,
                    'pos_key' => $this->normalizePosKey($item['pos_key'] ?? null),
                    'estimated_price' => max(0, (int) ($item['estimated_price'] ?? 0)),
                    'description' => trim((string) ($item['description'] ?? '')) ?: null,
                    'sort_order' => $order++,
                ]);
            }
        }

        if ($request->has('timelines')) {
            $package->timelines()->delete();
            $order = 0;
            foreach ($request->input('timelines', []) as $item) {
                $phase = trim((string) ($item['phase_title'] ?? ''));
                $activity = trim((string) ($item['activity'] ?? ''));
                if ($phase === '' || $activity === '') {
                    continue;
                }
                $package->timelines()->create([
                    'phase_title' => $phase,
                    'activity' => $activity,
                    'sort_order' => $order++,
                ]);
            }
        }
    }
}
