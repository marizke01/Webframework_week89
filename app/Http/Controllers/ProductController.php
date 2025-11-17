<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Tampilkan semua produk
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Form tambah produk
    public function create()
    {
        return view('products.create');
    }

    // Simpan produk
    public function store(Request $request)
    {
        $validate = $request->validate([
            'nama' => 'required|max:100',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|string',
        ]);

        Product::create($validate);

        return redirect()->route('products.index')->with('pesan', 'Produk berhasil ditambahkan!');
    }

    // Detail produk
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    // Form edit
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Update produk
    public function update(Request $request, Product $product)
    {
        $validate = $request->validate([
            'nama' => 'required|max:100',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|string',
        ]);

        $product->update($validate);

        return redirect()->route('products.show', $product->id)
                         ->with('pesan', 'Produk berhasil diperbarui!');
    }

    // Soft delete produk
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('pesan', 'Produk berhasil dihapus!');
    }
}
