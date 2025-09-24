<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
        'is_featured' => 'sometimes',
    ]);

    $data['slug'] = Str::slug($data['name']);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('categories', 'public');
    }

    $data['is_featured'] = $request->has('is_featured');

    Category::create($data);

    return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
}

public function update(Request $request, Category $category)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
        'is_featured' => 'sometimes',
    ]);

    $data['slug'] = Str::slug($data['name']);

    if ($request->hasFile('image')) {
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        $data['image'] = $request->file('image')->store('categories', 'public');
    }

    $data['is_featured'] = $request->has('is_featured');

    $category->update($data);

    return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
}

}
