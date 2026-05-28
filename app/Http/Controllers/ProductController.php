<?php
// app/Http/Controllers/ProductController.php

namespace App\Http\Controllers;

use App\Models\{Category, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->withTrashed(false);

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->status) {
            $query->where('is_available', $request->status === 'available');
        }

        $products   = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::active()->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('sort_order')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'name'              => 'required|string|max:150',
            'description'       => 'nullable|string|max:1000',
            'price'             => 'required|numeric|min:0',
            'cost_price'        => 'nullable|numeric|min:0',
            'sku'               => 'nullable|string|max:50|unique:products,sku',
            'preparation_time'  => 'nullable|integer|min:0',
            'is_available'      => 'boolean',
            'is_featured'       => 'boolean',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'category_id'      => $validated['category_id'],
            'name'             => $validated['name'],
            'slug'             => Str::slug($validated['name']),
            'description'      => $validated['description'] ?? null,
            'price'            => $validated['price'],
            'cost_price'       => $validated['cost_price'] ?? 0,
            'sku'              => $validated['sku'] ?? null,
            'preparation_time' => $validated['preparation_time'] ?? 0,
            'is_available'     => $request->boolean('is_available', true),
            'is_featured'      => $request->boolean('is_featured'),
            'image'            => $imagePath,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        $product->load('category');
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::active()->orderBy('sort_order')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'name'             => 'required|string|max:150',
            'description'      => 'nullable|string|max:1000',
            'price'            => 'required|numeric|min:0',
            'cost_price'       => 'nullable|numeric|min:0',
            'sku'              => 'nullable|string|max:50|unique:products,sku,' . $product->id,
            'preparation_time' => 'nullable|integer|min:0',
            'is_available'     => 'boolean',
            'is_featured'      => 'boolean',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'category_id'      => $validated['category_id'],
            'name'             => $validated['name'],
            'slug'             => Str::slug($validated['name']),
            'description'      => $validated['description'] ?? null,
            'price'            => $validated['price'],
            'cost_price'       => $validated['cost_price'] ?? 0,
            'sku'              => $validated['sku'] ?? null,
            'preparation_time' => $validated['preparation_time'] ?? 0,
            'is_available'     => $request->boolean('is_available'),
            'is_featured'      => $request->boolean('is_featured'),
            'image'            => $imagePath,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete(); // soft delete
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    // API internal — digunakan saat buat order
    public function apiList(Request $request)
    {
        $products = Product::with('category')
            ->available()
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->search, fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->get(['id', 'name', 'price', 'image', 'category_id', 'preparation_time']);

        return response()->json($products);
    }
}