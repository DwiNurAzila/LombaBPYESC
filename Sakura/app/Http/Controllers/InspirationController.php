<?php

namespace App\Http\Controllers;

use App\Models\Inspiration;
use Illuminate\Http\Request;

class InspirationController extends Controller
{
    public function index(Request $request)
    {
        $published = Inspiration::where('status', 'published')->get();

        $themes = $published->pluck('theme')->filter()->unique()->values();

        // Build available palettes from curated presets + any custom saved palette names in DB
        $presets = Inspiration::palettePresets();
        $palettes = collect($presets);

        foreach ($published as $item) {
            if ($item->palette_name && !$palettes->has($item->palette_name)) {
                $palettes->put($item->palette_name, $item->paletteColors());
            }
        }

        $query = Inspiration::where('status', 'published')->with(['images', 'creator']);

        if ($request->filled('theme')) {
            $query->where('theme', $request->string('theme')->toString());
        }

        if ($request->filled('palette')) {
            $query->where('palette_name', $request->string('palette')->toString());
        }

        $inspirations = $query->latest()->get();
        $featured = $inspirations->first();
        $gridInspirations = $inspirations->count() > 1 ? $inspirations->slice(1) : collect();

        return view('pelanggan.inspirasi.index', compact(
            'inspirations',
            'featured',
            'gridInspirations',
            'themes',
            'palettes'
        ));
    }

    public function show(Inspiration $inspiration)
    {
        if ($inspiration->status !== 'published') {
            abort(404);
        }

        $inspiration->load(['images', 'creator']);

        return view('pelanggan.inspirasi.show', compact('inspiration'));
    }
}
