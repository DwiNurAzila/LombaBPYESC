<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class AdminPackageController extends Controller
{
    public function index()
    {
        $packages = Package::with(['vendor.user'])->latest()->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function takedown(Request $request, Package $package)
    {
        $request->validate([
            'takedown_reason' => 'required|string|max:500',
        ]);

        $package->update([
            'is_taken_down' => true,
            'takedown_reason' => $request->takedown_reason,
        ]);

        return back()->with('success', 'Paket berhasil di-takedown.');
    }

    public function restore(Package $package)
    {
        $package->update([
            'is_taken_down' => false,
            'takedown_reason' => null,
        ]);

        return back()->with('success', 'Paket dipulihkan kembali.');
    }
}
