<?php

namespace App\Http\Controllers;

use App\Models\Inspiration;
use Illuminate\Http\Request;

class InspirationController extends Controller
{
    public function index(Request $request)
    {
        $query = Inspiration::where('status', 'published')->with('images');

        if ($request->filled('theme')) {
            $query->where('theme', $request->string('theme')->toString());
        }

        $inspirations = $query->latest()->get();
        $themes = Inspiration::where('status', 'published')->distinct()->pluck('theme')->filter()->values();

        return view('pelanggan.inspirasi.index', compact('inspirations', 'themes'));
    }

    public function show(Inspiration $inspiration)
    {
        if ($inspiration->status !== 'published') {
            abort(404);
        }

        $inspiration->load('images');

        return view('pelanggan.inspirasi.show', compact('inspiration'));
    }
}
