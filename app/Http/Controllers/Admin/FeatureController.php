<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feature;
use App\Rules\RichTextRequired;
use App\Support\ImageUpload;
use App\Support\RichText;

class FeatureController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');
        $featured = (string) $request->query('featured', '');

        $features = Feature::query()
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . addcslashes($search, '%_\\') . '%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)
                    ->orWhere('category', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('functions', 'like', $like)
                    ->orWhere('benefits', 'like', $like));
            })
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when(in_array($featured, ['1', '0'], true), fn ($q) => $q->where('is_featured', $featured === '1'))
            ->orderBy('order')->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Feature::whereNotNull('category')->where('category', '!=', '')
            ->distinct()->orderBy('category')->pluck('category');

        return view('admin.feature.index', compact('features', 'categories', 'search', 'category', 'featured'));
    }

    public function create()
    {
        return view('admin.feature.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'icon' => 'nullable|string|max:100',
            'description' => ['required', 'string', new RichTextRequired('Deskripsi fitur')],
            'image' => ImageUpload::RULE,
            'users' => 'nullable|string',
            'functions' => 'nullable|string',
            'benefits' => 'nullable|string',
            'workflow' => 'nullable|string',
            'order' => 'nullable|integer',
        ], ImageUpload::messages('image', 'Gambar fitur'));

        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_featured'] = $request->has('is_featured');
        $validated['description'] = RichText::clean($validated['description']);
        $validated['image'] = ImageUpload::replace($request, null, 'features');

        Feature::create($validated);

        return redirect()->route('admin.features.index')->with('success', 'Fitur berhasil ditambahkan!');
    }

    public function edit(Feature $feature)
    {
        return view('admin.feature.edit', compact('feature'));
    }

    public function update(Request $request, Feature $feature)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'icon' => 'nullable|string|max:100',
            'description' => ['required', 'string', new RichTextRequired('Deskripsi fitur')],
            'image' => ImageUpload::RULE,
            'users' => 'nullable|string',
            'functions' => 'nullable|string',
            'benefits' => 'nullable|string',
            'workflow' => 'nullable|string',
            'order' => 'nullable|integer',
        ], ImageUpload::messages('image', 'Gambar fitur'));

        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_featured'] = $request->has('is_featured');
        $validated['description'] = RichText::clean($validated['description']);
        $validated['image'] = ImageUpload::replace($request, $feature->image, 'features');

        $feature->update($validated);

        return redirect()->route('admin.features.index')->with('success', 'Fitur berhasil diperbarui!');
    }

    public function destroy(Feature $feature)
    {
        ImageUpload::delete($feature->image);
        $feature->delete();
        return redirect()->route('admin.features.index')->with('success', 'Fitur berhasil dihapus!');
    }
}

