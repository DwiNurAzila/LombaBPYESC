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

        return view('admin.inspirations.index', compact('inspirations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'theme' => 'required|string|max:100',
            'content' => 'required|string',
            'status' => 'required|in:draft,pending,published',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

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
                'content' => $validated['content'],
                'status' => $validated['status'],
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $idx => $file) {
                    if (!$file) {
                        continue;
                    }
                    $path = ImageWatermarkService::storeWithWatermark($file, 'inspirations', 'SAKURA');
                    $inspiration->images()->create([
                        'image_path' => $path,
                        'is_cover' => $idx === 0,
                        'sort_order' => $idx,
                    ]);
                }
            }
        });

        return back()->with('success', 'Konten inspirasi berhasil ditambahkan (foto otomatis diberi watermark).');
    }

    public function update(Request $request, Inspiration $inspiration)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'theme' => 'required|string|max:100',
            'content' => 'required|string',
            'status' => 'required|in:draft,pending,published',
        ]);

        $inspiration->update($validated);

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
}
