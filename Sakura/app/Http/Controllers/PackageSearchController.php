<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageSearchController extends Controller
{
    public function index(Request $request)
    {
        // Pilihan filter diambil dari data yang ada di database
        $venueTypes = Package::catalogVisible()->whereNotNull('venue_type')->distinct()->pluck('venue_type');
        $themes     = Package::catalogVisible()->whereNotNull('theme')->distinct()->pluck('theme');
        $locations  = Package::catalogVisible()->whereNotNull('location')->distinct()->pluck('location');

        $packages = null;

        if ($request->filled('budget')) {
            $request->validate([
                'budget'      => 'required|integer|min:1',
                'guest_count' => 'nullable|integer|min:1',
                'venue_type'  => 'nullable|string',
                'theme'       => 'nullable|string',
                'location'    => 'nullable|string',
                'sort'        => 'nullable|in:termurah,termahal,kapasitas',
            ]);

            $query = Package::catalogVisible()
                ->with('vendor')
                ->where('base_price', '<=', $request->budget)
                ->when($request->venue_type, fn ($q, $v) => $q->where('venue_type', $v))
                ->when($request->theme, fn ($q, $v) => $q->where('theme', $v))
                ->when($request->location, fn ($q, $v) => $q->where('location', $v))
                ->when($request->guest_count, fn ($q, $g) => $q->where('guest_capacity', '>=', $g))
                ->when($request->boolean('has_catering'), fn ($q) => $q->where('has_catering', true))
                ->when($request->boolean('has_decoration'), fn ($q) => $q->where('has_decoration', true))
                ->when($request->boolean('has_documentation'), fn ($q) => $q->where('has_documentation', true));

            match ($request->sort) {
                'termurah'  => $query->orderBy('base_price'),
                'kapasitas' => $query->orderByDesc('guest_capacity'),
                default     => $query->orderByDesc('base_price'), // termahal yang masih muat budget
            };

            $packages = $query->get();
        }

        return view('package-search', compact('venueTypes', 'themes', 'locations', 'packages'));
    }
}