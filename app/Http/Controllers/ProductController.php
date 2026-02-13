<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk dengan fitur pencarian dan pengurutan (Sorting).
     * Mendukung request AJAX untuk update tabel secara dinamis.
     */
    public function index(Request $request)
    {
        // Base Query: Join dengan tabel kategori untuk sorting berdasarkan nama kategori
        $query = Product::with(['category', 'unit'])
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name');

        // 1. Logika Pencarian (Search)
        // Mencari berdasarkan nama produk, barcode, atau nama kategori
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                  ->orWhere('products.barcode', 'like', "%{$search}%")
                  ->orWhere('categories.name', 'like', "%{$search}%");
            });
        }

        // 2. Logika Pengurutan (Sorting)
        $sortField = $request->input('sort_column', 'created_at');
        $sortDir   = $request->input('sort_direction', 'desc');
        
        // Whitelist kolom yang diizinkan untuk sorting (Mencegah SQL Injection)
        $allowedSorts = [
            'name'           => 'products.name',
            'barcode'        => 'products.barcode',
            'stock'          => 'products.stock',
            'purchase_price' => 'products.purchase_price',
            'selling_price'  => 'products.selling_price',
            'created_at'     => 'products.created_at',
            'category'       => 'categories.name',
        ];

        $direction = $sortDir === 'asc' ? 'asc' : 'desc';

        if (array_key_exists($sortField, $allowedSorts)) {
            $query->orderBy($allowedSorts[$sortField], $direction);
        } else {
            $query->orderBy('products.created_at', 'desc');
        }

        // Eksekusi Query
        $products = $query->get();
        // Ambil semua kategori untuk filter (jika diperlukan di UI)
        $categories = Category::orderBy('name')->get();

        // Jika Request adalah AJAX (dari fitur live search/sort), kembalikan partial view saja
        if ($request->ajax()) {
            return view('products._table_rows', compact('products', 'search'))->render();
        }

        // Tampilkan halaman full
        return view('products.index', compact('products', 'categories', 'search', 'sortField', 'sortDir'));
    }

    /**
     * Menampilkan form tambah produk
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        return view('products.create', compact('categories', 'units'));
    }

    /**
     * Menyimpan data produk baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi Input
        $validated = $request->validate([
            'barcode'        => 'nullable|string|max:255|unique:products,barcode',
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'stock'          => 'required|integer|min:0',
            'unit_id'        => 'required|exists:units,id',
            'purchase_price' => 'required|numeric|min:0', // Harga Beli
            'selling_price'  => 'required|numeric|min:0', // Harga Jual
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit produk
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $units      = Unit::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories', 'units'));
    }

    /**
     * Memperbarui data produk yang ada.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            // Validasi unik barcode kecuali untuk produk ini sendiri
            'barcode'        => 'nullable|string|max:255|unique:products,barcode,' . $product->id,
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'stock'          => 'required|integer|min:0',
            'unit_id'        => 'required|exists:units,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price'  => 'required|numeric|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk dari database.
     * Hati-hati: Sebaiknya cek relasi transaksi sebelum menghapus (Soft Delete lebih disarankan di production)
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
