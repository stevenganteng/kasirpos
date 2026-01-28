<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        return view('category.index', compact('categories'));
    }

    public function create()
    {
        return view('category.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = Category::create($validated);
        
        ActivityLog::log('create_category', $category, 'Category created');

        return redirect()->route('category.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $category = Category::with('products')->findOrFail($id);
        return view('category.show', compact('category'));
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('category.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);
        
        ActivityLog::log('update_category', $category, 'Category updated');

        return redirect()->route('category.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $user = auth()->user();
        
        // Only superadmin can soft delete
        if ($user->role !== 'superadmin') {
            return redirect()->route('category.index')
                ->with('error', 'Anda tidak memiliki izin untuk menghapus kategori');
        }

        $category = Category::findOrFail($id);
        
        // Check if category has products
        if ($category->products()->count() > 0) {
            return redirect()->route('category.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk');
        }

        $category->delete();
        
        ActivityLog::log('delete_category', $category, 'Category deleted');

        return redirect()->route('category.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}
