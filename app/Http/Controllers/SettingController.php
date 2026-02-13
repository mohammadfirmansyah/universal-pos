<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Setting;
use App\Models\Unit;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name'    => Setting::get('store_name', 'Toko Retail Jaya'),
            'store_address' => Setting::get('store_address', 'Jl. Raya Makmur No. 123'),
            'store_phone'   => Setting::get('store_phone', '0812-3456-7890'),
            'paper_size'    => Setting::get('paper_size', '58'),
        ];

        $categories = Category::orderBy('name')->get();
        $units      = Unit::orderBy('name')->get();

        return view('settings.index', compact('settings', 'categories', 'units'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name'    => 'required|string|max:100',
            'store_address' => 'required|string|max:255',
            'store_phone'   => 'required|string|max:30',
            'paper_size'    => 'required|in:58,80',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('settings.index')->with('success', 'Pengaturan berhasil disimpan!');
    }

    // ── Category CRUD ─────────────────────────────────
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        $category = Category::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'category' => $category]);
        }

        return redirect()->route('settings.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function destroyCategory(Category $category)
    {
        // Check if category is in use
        if ($category->products()->count() > 0) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Kategori masih digunakan oleh produk.'], 422);
            }
            return redirect()->route('settings.index')->with('error', 'Kategori masih digunakan oleh produk.');
        }

        $category->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('settings.index')->with('success', 'Kategori berhasil dihapus!');
    }

    // ── Unit CRUD ─────────────────────────────────────
    public function storeUnit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:units,name',
        ]);

        $unit = Unit::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'unit' => $unit]);
        }

        return redirect()->route('settings.index')->with('success', 'Satuan berhasil ditambahkan!');
    }

    public function destroyUnit(Unit $unit)
    {
        if ($unit->products()->count() > 0) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Satuan masih digunakan oleh produk.'], 422);
            }
            return redirect()->route('settings.index')->with('error', 'Satuan masih digunakan oleh produk.');
        }

        $unit->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('settings.index')->with('success', 'Satuan berhasil dihapus!');
    }
}
