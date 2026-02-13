<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Build lookup maps
        $categories = Category::pluck('id', 'name');
        $units = Unit::pluck('id', 'name');

        $products = [
            ['barcode' => 'PRD-001', 'name' => 'Beras Premium 5kg',  'category' => 'Beras',        'stock' => 50,  'unit' => 'Sak',    'purchase_price' => 62000,  'selling_price' => 68000],
            ['barcode' => 'PRD-002', 'name' => 'Beras Medium 5kg',   'category' => 'Beras',        'stock' => 35,  'unit' => 'Sak',    'purchase_price' => 55000,  'selling_price' => 60000],
            ['barcode' => 'PRD-003', 'name' => 'Gula Pasir 1kg',     'category' => 'Gula',         'stock' => 80,  'unit' => 'Kg',     'purchase_price' => 14000,  'selling_price' => 16000],
            ['barcode' => 'PRD-004', 'name' => 'Minyak Goreng 1L',   'category' => 'Minyak Goreng','stock' => 60,  'unit' => 'Liter',  'purchase_price' => 18000,  'selling_price' => 20000],
            ['barcode' => 'PRD-005', 'name' => 'Minyak Goreng 2L',   'category' => 'Minyak Goreng','stock' => 25,  'unit' => 'Liter',  'purchase_price' => 34000,  'selling_price' => 38000],
            ['barcode' => 'PRD-006', 'name' => 'Telur Ayam 1kg',     'category' => 'Telur',        'stock' => 40,  'unit' => 'Kg',     'purchase_price' => 26000,  'selling_price' => 29000],
            ['barcode' => 'PRD-007', 'name' => 'Tepung Terigu 1kg',  'category' => 'Tepung',       'stock' => 45,  'unit' => 'Kg',     'purchase_price' => 10000,  'selling_price' => 12000],
            ['barcode' => 'PRD-008', 'name' => 'Garam Halus 250g',   'category' => 'Bumbu Dapur',  'stock' => 100, 'unit' => 'Pcs',    'purchase_price' => 3000,   'selling_price' => 4000],
            ['barcode' => 'PRD-009', 'name' => 'Kecap Manis 600ml',  'category' => 'Bumbu Dapur',  'stock' => 30,  'unit' => 'Botol',  'purchase_price' => 16000,  'selling_price' => 19000],
            ['barcode' => 'PRD-010', 'name' => 'Mie Instan (1 dus)', 'category' => 'Mie Instan',   'stock' => 20,  'unit' => 'Dus',    'purchase_price' => 95000,  'selling_price' => 110000],
            ['barcode' => 'PRD-011', 'name' => 'Susu Kental Manis',  'category' => 'Susu',         'stock' => 5,   'unit' => 'Kaleng', 'purchase_price' => 10000,  'selling_price' => 12500],
            ['barcode' => 'PRD-012', 'name' => 'Sabun Mandi Batang', 'category' => 'Perlengkapan', 'stock' => 3,   'unit' => 'Pcs',    'purchase_price' => 3500,   'selling_price' => 5000],
            ['barcode' => 'PRD-013', 'name' => 'Deterjen Bubuk 1kg', 'category' => 'Perlengkapan', 'stock' => 8,   'unit' => 'Pcs',    'purchase_price' => 18000,  'selling_price' => 22000],
            ['barcode' => 'PRD-014', 'name' => 'Kopi Bubuk 250g',    'category' => 'Minuman',      'stock' => 15,  'unit' => 'Pcs',    'purchase_price' => 22000,  'selling_price' => 26000],
            ['barcode' => 'PRD-015', 'name' => 'Teh Celup (isi 25)', 'category' => 'Minuman',      'stock' => 0,   'unit' => 'Box',    'purchase_price' => 8000,   'selling_price' => 10000],
        ];

        foreach ($products as $data) {
            Product::create([
                'barcode'        => $data['barcode'],
                'name'           => $data['name'],
                'category_id'    => $categories[$data['category']] ?? null,
                'stock'          => $data['stock'],
                'unit_id'        => $units[$data['unit']] ?? null,
                'purchase_price' => $data['purchase_price'],
                'selling_price'  => $data['selling_price'],
            ]);
        }
    }
}
