<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePackageRequest;
use App\Http\Requests\UpdatePackageRequest;
use App\Models\Package;
use App\Models\PackageCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class VendorPackageController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Package::class);
        $vendor = auth()->user()->vendorProfile;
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
        $vendor = auth()->user()->vendorProfile;

        DB::transaction(function () use ($request, $vendor) {
            $package = $vendor->packages()->create([
                'package_category_id' => $request->package_category_id,
                'name' => $request->name,
                'description' => $request->description,
                'base_price' => $request->base_price,
                'guest_capacity' => $request->guest_capacity,
                'duration_hours' => $request->duration_hours,
                'location' => $request->location,
                'venue_type' => $request->venue_type,
                'status' => $request->status,
                'has_catering' => $request->boolean('has_catering'),
                'has_decoration' => $request->boolean('has_decoration'),
                'has_documentation' => $request->boolean('has_documentation'),
            ]);

            $this->syncImages($request, $package);
            $this->syncDetails($request, $package);
        });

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

        DB::transaction(function () use ($request, $package) {
            $package->update([
                'package_category_id' => $request->package_category_id,
                'name' => $request->name,
                'description' => $request->description,
                'base_price' => $request->base_price,
                'guest_capacity' => $request->guest_capacity,
                'duration_hours' => $request->duration_hours,
                'location' => $request->location,
                'venue_type' => $request->venue_type,
                'status' => $package->is_taken_down ? 'takedown' : $request->status,
                'has_catering' => $request->boolean('has_catering'),
                'has_decoration' => $request->boolean('has_decoration'),
                'has_documentation' => $request->boolean('has_documentation'),
            ]);

            $this->syncImages($request, $package, replaceCover: true);
            $this->syncDetails($request, $package);
        });

        return redirect()->route('vendor.packages.index')->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Package $package)
    {
        Gate::authorize('delete', $package);

        foreach ($package->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        foreach ($package->galleries as $gallery) {
            Storage::disk('public')->delete($gallery->file_path);
            $gallery->delete();
        }

        $package->delete();

        return redirect()->route('vendor.packages.index')->with('success', 'Paket berhasil dihapus.');
    }

    private function syncImages(Request $request, Package $package, bool $replaceCover = false): void
    {
        if ($request->hasFile('cover_image')) {
            if ($replaceCover) {
                foreach ($package->images()->where('is_cover', true)->get() as $oldImg) {
                    Storage::disk('public')->delete($oldImg->image_path);
                    $oldImg->delete();
                }
                foreach ($package->galleries as $oldGallery) {
                    Storage::disk('public')->delete($oldGallery->file_path);
                    $oldGallery->delete();
                }
            }

            $path = $request->file('cover_image')->store('packages', 'public');
            $package->images()->create([
                'image_path' => $path,
                'is_cover' => true,
                'sort_order' => 0,
            ]);
            $package->galleries()->create([
                'file_path' => $path,
                'type' => 'image',
            ]);
        }

        if ($request->hasFile('gallery_images')) {
            $order = 1;
            foreach ($request->file('gallery_images') as $file) {
                if (!$file) {
                    continue;
                }
                $path = $file->store('packages', 'public');
                $package->images()->create([
                    'image_path' => $path,
                    'is_cover' => false,
                    'sort_order' => $order++,
                ]);
                $package->galleries()->create([
                    'file_path' => $path,
                    'type' => 'image',
                ]);
            }
        }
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
