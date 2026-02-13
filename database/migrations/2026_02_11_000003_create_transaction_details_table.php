<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel 'transaction_details'
// Tabel ini menyimpan detail item per transaksi (relasi many-to-many antara transactions & products)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_details', function (Blueprint $table) {
            // Primary key auto-increment
            $table->id();

            // Foreign key ke tabel transactions
            // constrained() otomatis mereferensikan tabel 'transactions' kolom 'id'
            // onDelete('cascade') memastikan detail ikut terhapus jika transaksi induk dihapus
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade');

            // Foreign key ke tabel products
            // constrained() otomatis mereferensikan tabel 'products' kolom 'id'
            // onDelete('cascade') memastikan detail ikut terhapus jika produk dihapus
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // Jumlah/kuantitas produk yang dibeli dalam transaksi ini
            $table->integer('quantity');

            // Harga produk saat transaksi berlangsung (snapshot harga)
            // Disimpan terpisah agar histori harga tetap akurat meskipun harga produk berubah
            $table->decimal('price_at_transaction', 15, 2);

            // Subtotal = quantity * price_at_transaction
            $table->decimal('subtotal', 15, 2);

            // Kolom created_at dan updated_at otomatis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Hapus tabel transaction_details saat rollback migration
        Schema::dropIfExists('transaction_details');
    }
};
