<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Menampilkan semua kategori
    public function index(Request $request)
    {
        $perPage = min(max($request->integer('per_page', 10), 1), 50);

        $categories = Category::with('items')
            ->latest()
            ->paginate($perPage);

        return CategoryResource::collection($categories);
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $category = Category::create($validated);

        return (new CategoryResource($category))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail kategori
    public function show(Category $category)
    {
        $category->load('items');

        return new CategoryResource($category);
    }

    // Mengubah kategori
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $category->update($validated);

        return new CategoryResource($category);
    }

    // Menghapus kategori
    public function destroy(Category $category)
    {
        if ($category->items()->exists()) {
            return response()->json([
                'message' => 'Kategori tidak dapat dihapus karena masih memiliki barang.'
            ], 409);
        }

        $category->delete();

        return response()->noContent();
    }
}
