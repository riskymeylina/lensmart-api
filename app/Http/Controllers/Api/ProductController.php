<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $category = $request->query('category');

        $products = Product::query()
            ->when($q, fn($query) => $query->where('name', 'like', "%{$q}%"))
            ->when($category, fn($query) => $query->where('category', $category))
            ->orderByDesc('id')
            ->paginate((int) $request->query('per_page', 20));

        return response()->json($products);
    }

    public function show(Product $product)
    {
        return response()->json($product);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|min:0',
            'image'       => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'rating'      => 'required|numeric|min:0|max:5',
            'isPowered'   => 'required|boolean',
            'category'    => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        // Casting price and rating to correct types
        $price = (int) $request->price;
        $rating = (float) $request->rating;

        $imagePath = $request->file('image')->store('images', 'public');

        $product = Product::create([
            'name'        => $request->name,
            'price'       => $price,
            'imageUrl'    => $imagePath,
            'rating'      => $rating,
            'isPowered'   => $request->isPowered,
            'category'    => $request->category,
            'description' => $request->description,
        ]);

        return response()->json($product, 201);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'rating'      => 'required|numeric|min:0|max:5',
            'isPowered'   => 'required|boolean',
            'category'    => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        // Casting price and rating to correct types
        $price = (int) $request->price;
        $rating = (float) $request->rating;

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($product->imageUrl && Storage::disk('public')->exists($product->imageUrl)) {
                Storage::disk('public')->delete($product->imageUrl);
            }
            $imagePath = $request->file('image')->store('images', 'public');
            $product->imageUrl = $imagePath;
        }

        $product->update([
            'name'        => $request->name,
            'price'       => $price,
            'rating'      => $rating,
            'isPowered'   => $request->isPowered,
            'category'    => $request->category,
            'description' => $request->description ?? $product->description,
        ]);

        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        if ($product->imageUrl && Storage::disk('public')->exists($product->imageUrl)) {
            Storage::disk('public')->delete($product->imageUrl);
        }

        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus'], 200);
    }
}
