<?php

namespace App\Http\Controllers;

use App\Models\VerificationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminVerificationDocumentController extends Controller
{
    public function index()
    {
        $documents = VerificationDocument::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.verification-documents.index', compact('documents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'is_required' => 'boolean',
            'is_active' => 'boolean',
            'max_size_kb' => 'required|integer|min:2048|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $baseSlug = Str::slug($validated['name'], '_');
        $slug = $baseSlug ?: 'doc';
        $counter = 1;
        while (VerificationDocument::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}_{$counter}";
            $counter++;
        }

        VerificationDocument::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'is_required' => $request->boolean('is_required', true),
            'is_active' => $request->boolean('is_active', true),
            'allowed_mimes' => 'pdf,jpg,jpeg,png',
            'max_size_kb' => $validated['max_size_kb'],
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', "Dokumen wajib \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function update(Request $request, VerificationDocument $document)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'is_required' => 'boolean',
            'is_active' => 'boolean',
            'max_size_kb' => 'required|integer|min:2048|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $document->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_required' => $request->boolean('is_required'),
            'is_active' => $request->boolean('is_active'),
            'max_size_kb' => $validated['max_size_kb'],
            'sort_order' => $validated['sort_order'] ?? $document->sort_order,
        ]);

        return back()->with('success', "Dokumen \"{$document->name}\" berhasil diperbarui.");
    }

    public function destroy(VerificationDocument $document)
    {
        $document->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
