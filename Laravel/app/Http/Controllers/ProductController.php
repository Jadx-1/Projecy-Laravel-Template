<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        $outOfStockCount = Product::where('stock', '<=', 0)->count();
        $lowStockCount = Product::whereBetween('stock', [1, 5])->count();

        return view('products.index', compact('products', 'outOfStockCount', 'lowStockCount'));
    }

    public function apiData()
    {
        $products = Product::latest()->get();

        return response()->json($products);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('products.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|integer',
            'stock' => 'required|integer|min:0',
        ];

        if ($request->hasFile('image')) {
            $rules['image'] = 'image|mimes:jpeg,png,jpg,gif|max:2048';
        } else {
            $rules['image'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        try {
            $imageName = 'default.jpg';

            if ($request->hasFile('image')) {
                $imageName = time() . '.' . $request->file('image')->extension();
                $request->file('image')->move(public_path('images'), $imageName);
            }

            $product = Product::create([
                'image' => $imageName,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? '',
                'price' => $validated['price'],
                'stock' => $validated['stock'],
            ]);

            return redirect()
                ->route('products.index')
                ->with('alert_title', 'Produk Ditambahkan!')
                ->with('success', 'Produk "' . $product->name . '" berhasil disimpan.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('alert_title', 'Gagal Menyimpan!')
                ->with('error', 'Terjadi kesalahan saat menyimpan produk.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|integer',
            'stock' => 'required|integer|min:0',
        ];

        if ($request->hasFile('image')) {
            $rules['image'] = 'image|mimes:jpeg,png,jpg,gif|max:2048';
        } else {
            $rules['image'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        try {
            if ($request->hasFile('image')) {
                $validated['image'] = time() . '.' . $request->file('image')->extension();
                $request->file('image')->move(public_path('images'), $validated['image']);
            } else {
                $validated['image'] = $request->input('image', $product->image ?? 'default.jpg');
            }

            $validated['description'] = $validated['description'] ?? '';
            $product->update($validated);

            return redirect()
                ->route('products.index')
                ->with('alert_title', 'Produk Diperbarui!')
                ->with('success', 'Produk "' . $product->name . '" berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('alert_title', 'Gagal Memperbarui!')
                ->with('error', 'Terjadi kesalahan saat memperbarui produk.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        try {
            $productName = $product->name;
            $product->delete();

            return redirect()
                ->route('products.index')
                ->with('alert_title', 'Produk Dihapus!')
                ->with('success', 'Produk "' . $productName . '" berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('products.index')
                ->with('alert_title', 'Gagal Menghapus!')
                ->with('error', 'Terjadi kesalahan saat menghapus produk.');
        }
    }
}
