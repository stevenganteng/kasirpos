<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $request->search . '%')
                  ->orWhere('barcode', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->orderBy('nama')->paginate(20);
        $categories = Category::orderBy('name')->get();

        return view('product.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|max:255|unique:products',
            'nama' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'barcode' => 'nullable|string|max:255|unique:products',
        ]);

        // Only generate barcode if completely empty
        // If user provides barcode, use it as is (no override)
        if (empty($validated['barcode']) || trim($validated['barcode']) === '') {
            $tempProduct = new Product();
            $tempProduct->kode_barang = $validated['kode_barang'];
            $validated['barcode'] = $tempProduct->generateBarcode();
        } else {
            // Barcode provided manually, use it
            $barcode = trim($validated['barcode']);
            // Only normalize if format is invalid
            if (strlen($barcode) != 13 || !ctype_digit($barcode)) {
                $validated['barcode'] = Product::normalizeBarcode($barcode);
            } else {
                // Already valid, use as is
                $validated['barcode'] = $barcode;
            }
        }

        $product = Product::create($validated);
        
        ActivityLog::log('create_product', $product, 'Product created');

        return redirect()->route('product.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('product.show', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'kode_barang' => 'required|string|max:255|unique:products,kode_barang,' . $id,
            'nama' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'barcode' => 'nullable|string|max:255|unique:products,barcode,' . $id,
        ]);

        // Handle barcode: NEVER override if user provided one
        // If barcode field is empty in form, keep existing barcode from database
        if (empty($validated['barcode']) || trim($validated['barcode']) === '') {
            // If form field is empty, keep existing barcode from database
            // Only generate if database barcode is also empty
            if (empty($product->barcode)) {
                // Database barcode is empty, generate new one
                $tempProduct = new Product();
                $tempProduct->kode_barang = $validated['kode_barang'];
                $validated['barcode'] = $tempProduct->generateBarcode();
            } else {
                // Keep existing barcode from database (don't override)
                $validated['barcode'] = $product->barcode;
            }
        } else {
            // Barcode provided manually in form, use it
            $barcode = trim($validated['barcode']);
            // Only normalize if numeric and not 13 digits (for EAN-13 compatibility)
            if (ctype_digit($barcode) && strlen($barcode) != 13) {
                $validated['barcode'] = Product::normalizeBarcode($barcode);
            } else {
                // Alphanumeric or already valid numeric, use as is
                $validated['barcode'] = $barcode;
            }
        }

        $product->update($validated);
        
        ActivityLog::log('update_product', $product, 'Product updated');

        return redirect()->route('product.index')
            ->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $user = auth()->user();
        
        // Only superadmin can soft delete
        if ($user->role !== 'superadmin') {
            return redirect()->route('product.index')
                ->with('error', 'Anda tidak memiliki izin untuk menghapus barang');
        }

        $product = Product::findOrFail($id);
        $product->delete();
        
        ActivityLog::log('delete_product', $product, 'Product deleted');

        return redirect()->route('product.index')
            ->with('success', 'Barang berhasil dihapus');
    }
}
