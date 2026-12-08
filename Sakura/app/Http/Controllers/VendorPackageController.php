<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Http\Requests\StorePackageRequest;
use App\Http\Requests\UpdatePackageRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class VendorPackageController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Package::class);
        $vendor = auth()->user()->vendorProfile;
        $packages = $vendor->packages()->with('galleries')->latest()->get();

        return view('vendor.packages.index', compact('packages'));
    }

    public function create()
    {
        Gate::authorize('create', Package::class);
        return view('vendor.packages.create');
    }

    public function store(StorePackageRequest $request)
    {
        Gate::authorize('create', Package::class);
        $vendor = auth()->user()->vendorProfile;

        $package = $vendor->packages()->create([
            'name' => $request->name,
            'description' => $request->description,
            'base_price' => $request->base_price,
            'guest_capacity' => $request->guest_capacity,
            'duration_hours' => $request->duration_hours,
            'location' => $request->location,
            'has_catering' => $request->boolean('has_catering'),
            'has_decoration' => $request->boolean('has_decoration'),
            'has_documentation' => $request->boolean('has_documentation'),
        ]);

        // Handle Upload Gambar
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('packages', 'public');
            
            // Simpan ke tabel package_galleries
            $package->galleries()->create([
                'file_path' => $path,
                'type' => 'image',
            ]);
        }

        return redirect()->route('vendor.packages.index')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Package $package)
    {
        Gate::authorize('update', $package);
        $package->load('galleries'); // Load gambar agar bisa ditampilkan di form edit

        return view('vendor.packages.edit', compact('package'));
    }

    public function update(UpdatePackageRequest $request, Package $package)
    {
        Gate::authorize('update', $package);

        $package->update([
            'name' => $request->name,
            'description' => $request->description,
            'base_price' => $request->base_price,
            'guest_capacity' => $request->guest_capacity,
            'duration_hours' => $request->duration_hours,
            'location' => $request->location,
            'has_catering' => $request->boolean('has_catering'),
            'has_decoration' => $request->boolean('has_decoration'),
            'has_documentation' => $request->boolean('has_documentation'),
        ]);

        // Handle Update Gambar (jika user mengunggah gambar baru)
        if ($request->hasFile('cover_image')) {
            // Hapus gambar lama jika ada
            $oldGallery = $package->galleries()->first();
            if ($oldGallery && Storage::disk('public')->exists($oldGallery->file_path)) {
                Storage::disk('public')->delete($oldGallery->file_path);
                $oldGallery->delete();
            }

            // Simpan gambar baru
            $path = $request->file('cover_image')->store('packages', 'public');
            $package->galleries()->create([
                'file_path' => $path,
                'type' => 'image',
            ]);
        }

        return redirect()->route('vendor.packages.index')->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Package $package)
    {
        Gate::authorize('delete', $package);

        // Hapus semua gambar terkait sebelum menghapus paket
        foreach ($package->galleries as $gallery) {
            if (Storage::disk('public')->exists($gallery->file_path)) {
                Storage::disk('public')->delete($gallery->file_path);
            }
            $gallery->delete();
        }

        $package->delete();

        return redirect()->route('vendor.packages.index')->with('success', 'Paket berhasil dihapus.');
    }
}