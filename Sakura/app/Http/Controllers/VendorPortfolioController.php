<?php

namespace App\Http\Controllers;

use App\Models\VendorPortfolio;
use App\Models\VendorPortfolioImage;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class VendorPortfolioController extends Controller
{
    public const MAX_ALBUMS_PER_VENDOR = 10;
    public const MAX_IMAGES_PER_ALBUM = 20;

    public function __construct(private ImageUploadService $imageUploader)
    {
    }

    public function index()
    {
        Gate::authorize('viewAny', VendorPortfolio::class);
        $vendor = auth()->user()->freshVendorProfile();

        $portfolios = $vendor->portfolios()
            ->with(['images', 'package'])
            ->get();

        return view('vendor.portfolios.index', [
            'portfolios' => $portfolios,
            'albumCount' => $portfolios->count(),
            'maxAlbums' => self::MAX_ALBUMS_PER_VENDOR,
        ]);
    }

    public function create()
    {
        Gate::authorize('create', VendorPortfolio::class);
        $vendor = auth()->user()->freshVendorProfile();

        if ($vendor->portfolios()->count() >= self::MAX_ALBUMS_PER_VENDOR) {
            return redirect()->route('vendor.portfolios.index')
                ->with('error', 'Batas maksimal ' . self::MAX_ALBUMS_PER_VENDOR . ' album portofolio telah tercapai.');
        }

        $packages = $vendor->packages()->orderBy('name')->get();

        return view('vendor.portfolios.create', compact('packages'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', VendorPortfolio::class);
        $vendor = auth()->user()->freshVendorProfile();

        if ($vendor->portfolios()->count() >= self::MAX_ALBUMS_PER_VENDOR) {
            throw ValidationException::withMessages([
                'title' => 'Maksimal ' . self::MAX_ALBUMS_PER_VENDOR . ' album portofolio per vendor.',
            ]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'event_date' => 'nullable|date',
            'venue_type' => 'required|in:indoor,outdoor,both',
            'city' => 'required|string|max:100',
            'package_id' => 'nullable|integer|exists:packages,id',
            'status' => 'nullable|in:visible,hidden',
            'images' => 'nullable|array|max:' . self::MAX_IMAGES_PER_ALBUM,
            'images.*' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:5120',
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|string|max:255',
            'cover_index' => 'nullable|integer|min:0',
        ], [
            'images.max' => 'Maksimal ' . self::MAX_IMAGES_PER_ALBUM . ' foto per album.',
            'images.*.mimes' => 'Semua foto portofolio harus berformat JPG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran tiap foto maksimal 5 MB.',
        ]);

        if (!empty($validated['package_id'])) {
            $ownsPackage = $vendor->packages()->where('id', $validated['package_id'])->exists();
            if (!$ownsPackage) {
                throw ValidationException::withMessages([
                    'package_id' => 'Paket yang dipilih tidak valid untuk vendor ini.',
                ]);
            }
        }

        $uploadedFiles = [];

        try {
            $portfolio = DB::transaction(function () use ($request, $vendor, $validated, &$uploadedFiles) {
                $portfolio = $vendor->portfolios()->create([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'event_date' => $validated['event_date'] ?? null,
                    'venue_type' => $validated['venue_type'],
                    'city' => $validated['city'],
                    'package_id' => $validated['package_id'] ?? null,
                    'status' => $validated['status'] ?? 'visible',
                ]);

                $files = array_values(array_filter($request->file('images', [])));
                $coverIndex = (int) ($validated['cover_index'] ?? 0);
                if ($coverIndex >= count($files)) {
                    $coverIndex = 0;
                }
                $captions = $request->input('captions', []);

                foreach ($files as $idx => $file) {
                    $stored = $this->imageUploader->storeWithThumbnail(
                        $file,
                        "portfolios/{$vendor->id}/{$portfolio->id}",
                        "images.{$idx}"
                    );
                    $uploadedFiles[] = $stored;

                    $portfolio->images()->create([
                        'image_url' => $stored['image_path'],
                        'thumbnail_url' => $stored['thumbnail_path'],
                        'caption' => trim((string) ($captions[$idx] ?? '')) ?: null,
                        'is_cover' => $idx === $coverIndex,
                        'order_index' => $idx,
                    ]);
                }

                return $portfolio;
            });
        } catch (\Throwable $e) {
            foreach ($uploadedFiles as $pair) {
                $this->imageUploader->deletePair($pair['image_path'], $pair['thumbnail_path']);
            }
            throw $e;
        }

        return redirect()->route('vendor.portfolios.edit', $portfolio)
            ->with('success', 'Album portofolio berhasil dibuat.');
    }

    public function edit(VendorPortfolio $portfolio)
    {
        Gate::authorize('update', $portfolio);
        $vendor = auth()->user()->freshVendorProfile();
        $portfolio->load(['images', 'package']);
        $packages = $vendor->packages()->orderBy('name')->get();

        return view('vendor.portfolios.edit', [
            'portfolio' => $portfolio,
            'packages' => $packages,
            'maxImages' => self::MAX_IMAGES_PER_ALBUM,
        ]);
    }

    public function update(Request $request, VendorPortfolio $portfolio)
    {
        Gate::authorize('update', $portfolio);
        $vendor = auth()->user()->freshVendorProfile();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'event_date' => 'nullable|date',
            'venue_type' => 'required|in:indoor,outdoor,both',
            'city' => 'required|string|max:100',
            'package_id' => 'nullable|integer|exists:packages,id',
            'status' => 'required|in:visible,hidden',
            'selected_cover_id' => 'nullable|integer',
            'existing_images' => 'nullable|array',
            'existing_images.*.order_index' => 'nullable|integer|min:0|max:999',
            'existing_images.*.caption' => 'nullable|string|max:255',
            'images' => 'nullable|array',
            'images.*' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:5120',
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|string|max:255',
        ], [
            'images.*.mimes' => 'Semua foto portofolio harus berformat JPG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran tiap foto maksimal 5 MB.',
        ]);

        if (!empty($validated['package_id'])) {
            $ownsPackage = $vendor->packages()->where('id', $validated['package_id'])->exists();
            if (!$ownsPackage) {
                throw ValidationException::withMessages([
                    'package_id' => 'Paket yang dipilih tidak valid untuk vendor ini.',
                ]);
            }
        }

        $newFiles = array_values(array_filter($request->file('images', [])));
        $existingCount = $portfolio->images()->count();
        if (($existingCount + count($newFiles)) > self::MAX_IMAGES_PER_ALBUM) {
            throw ValidationException::withMessages([
                'images' => 'Maksimal ' . self::MAX_IMAGES_PER_ALBUM . ' foto per album (saat ini tersimpan ' . $existingCount . ' foto).',
            ]);
        }

        $uploadedFiles = [];

        try {
            DB::transaction(function () use ($request, $vendor, $portfolio, $validated, $newFiles, &$uploadedFiles) {
                $portfolio->update([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'event_date' => $validated['event_date'] ?? null,
                    'venue_type' => $validated['venue_type'],
                    'city' => $validated['city'],
                    'package_id' => $validated['package_id'] ?? null,
                    'status' => $validated['status'],
                ]);

                foreach ($request->input('existing_images', []) as $imageId => $attrs) {
                    $img = $portfolio->images()->where('id', $imageId)->first();
                    if (!$img || !is_array($attrs)) {
                        continue;
                    }
                    $img->update([
                        'order_index' => max(0, (int) ($attrs['order_index'] ?? $img->order_index)),
                        'caption' => trim((string) ($attrs['caption'] ?? '')) ?: null,
                    ]);
                }

                if ($request->filled('selected_cover_id')) {
                    $selected = $portfolio->images()->where('id', (int) $request->selected_cover_id)->first();
                    if ($selected) {
                        $portfolio->images()->update(['is_cover' => false]);
                        $selected->update(['is_cover' => true]);
                    }
                }

                $hasCover = $portfolio->images()->where('is_cover', true)->exists();
                $nextOrder = ((int) $portfolio->images()->max('order_index')) + 1;
                $captions = $request->input('captions', []);

                foreach ($newFiles as $idx => $file) {
                    $stored = $this->imageUploader->storeWithThumbnail(
                        $file,
                        "portfolios/{$vendor->id}/{$portfolio->id}",
                        "images.{$idx}"
                    );
                    $uploadedFiles[] = $stored;

                    $isCover = !$hasCover && $idx === 0;
                    if ($isCover) {
                        $hasCover = true;
                    }

                    $portfolio->images()->create([
                        'image_url' => $stored['image_path'],
                        'thumbnail_url' => $stored['thumbnail_path'],
                        'caption' => trim((string) ($captions[$idx] ?? '')) ?: null,
                        'is_cover' => $isCover,
                        'order_index' => $nextOrder++,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($uploadedFiles as $pair) {
                $this->imageUploader->deletePair($pair['image_path'], $pair['thumbnail_path']);
            }
            throw $e;
        }

        return redirect()->route('vendor.portfolios.edit', $portfolio)
            ->with('success', 'Album portofolio berhasil diperbarui.');
    }

    public function uploadImages(Request $request, VendorPortfolio $portfolio)
    {
        Gate::authorize('update', $portfolio);
        $vendor = auth()->user()->freshVendorProfile();

        $request->validate([
            'images' => 'required|array|min:1',
            'images.*' => 'required|file|mimes:jpeg,png,jpg,webp|max:5120',
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|string|max:255',
        ], [
            'images.required' => 'Pilih minimal 1 foto untuk diunggah.',
            'images.*.mimes' => 'Semua foto harus berformat JPG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran tiap foto maksimal 5 MB.',
        ]);

        $newFiles = array_values(array_filter($request->file('images', [])));
        $existingCount = $portfolio->images()->count();
        if (($existingCount + count($newFiles)) > self::MAX_IMAGES_PER_ALBUM) {
            throw ValidationException::withMessages([
                'images' => 'Maksimal ' . self::MAX_IMAGES_PER_ALBUM . ' foto per album.',
            ]);
        }

        $uploadedFiles = [];

        try {
            DB::transaction(function () use ($request, $vendor, $portfolio, $newFiles, &$uploadedFiles) {
                $hasCover = $portfolio->images()->where('is_cover', true)->exists();
                $nextOrder = ((int) $portfolio->images()->max('order_index')) + 1;
                $captions = $request->input('captions', []);

                foreach ($newFiles as $idx => $file) {
                    $stored = $this->imageUploader->storeWithThumbnail(
                        $file,
                        "portfolios/{$vendor->id}/{$portfolio->id}",
                        "images.{$idx}"
                    );
                    $uploadedFiles[] = $stored;

                    $isCover = !$hasCover && $idx === 0;
                    if ($isCover) {
                        $hasCover = true;
                    }

                    $portfolio->images()->create([
                        'image_url' => $stored['image_path'],
                        'thumbnail_url' => $stored['thumbnail_path'],
                        'caption' => trim((string) ($captions[$idx] ?? '')) ?: null,
                        'is_cover' => $isCover,
                        'order_index' => $nextOrder++,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($uploadedFiles as $pair) {
                $this->imageUploader->deletePair($pair['image_path'], $pair['thumbnail_path']);
            }
            throw $e;
        }

        return redirect()->route('vendor.portfolios.edit', $portfolio)
            ->with('success', count($newFiles) . ' foto berhasil ditambahkan ke album.');
    }

    public function setCover(VendorPortfolio $portfolio, VendorPortfolioImage $image)
    {
        Gate::authorize('update', $portfolio);

        if ($image->portfolio_id !== $portfolio->id) {
            abort(404);
        }

        DB::transaction(function () use ($portfolio, $image) {
            $portfolio->images()->update(['is_cover' => false]);
            $image->update(['is_cover' => true]);
        });

        return back()->with('success', 'Foto cover album berhasil diperbarui.');
    }

    public function destroyImage(VendorPortfolio $portfolio, VendorPortfolioImage $image)
    {
        Gate::authorize('update', $portfolio);

        if ($image->portfolio_id !== $portfolio->id) {
            abort(404);
        }

        $wasCover = $image->is_cover;
        $this->imageUploader->deletePair($image->image_url, $image->thumbnail_url);
        $image->delete();

        $note = 'Foto portofolio berhasil dihapus.';
        if ($wasCover) {
            $nextCover = $portfolio->images()->orderBy('order_index')->orderBy('id')->first();
            if ($nextCover) {
                $nextCover->update(['is_cover' => true]);
                $note = 'Foto cover album dihapus. Foto urutan pertama otomatis menjadi cover baru.';
            }
        }

        return back()->with('success', $note);
    }

    public function destroy(VendorPortfolio $portfolio)
    {
        Gate::authorize('delete', $portfolio);

        // Soft delete album; linked Package remains untouched (GAL-15).
        $portfolio->delete();

        return redirect()->route('vendor.portfolios.index')
            ->with('success', 'Album portofolio berhasil dihapus. Paket terkait tetap aman.');
    }
}
