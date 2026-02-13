<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel 'products'
// Tabel ini menyimpan data master produk sembako beserta informasi stok dan harga
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            // Primary key auto-increment
            $table->id();

            // Kode produk unik, digunakan sebagai identifier bisnis (misal: PRD-001)
            $table->string('code')->unique();

            // Nama produk sembako (misal: Beras Premium, Minyak Goreng)
            $table->string('name');

            // Kategori produk untuk pengelompokan (misal: Beras, Minyak, Gula)
            $table->string('category');

            // Jumlah stok yang tersedia saat ini
            $table->integer('stock');

            // Satuan produk (misal: kg, liter, pcs, sak)
            $table->string('unit');

            // Harga beli dari supplier — decimal(15,2) untuk presisi mata uang
            $table->decimal('purchase_price', 15, 2);

            // Harga jual ke konsumen — decimal(15,2) untuk presisi mata uang
            $table->decimal('selling_price', 15, 2);

            // Kolom created_at dan updated_at otomatis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Hapus tabel products saat rollback migration
        Schema::dropIfExists('products');
    }
};
