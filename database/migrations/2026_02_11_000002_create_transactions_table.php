<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel 'transactions'
// Tabel ini menyimpan data header transaksi penjualan sembako
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            // Primary key auto-increment
            $table->id();

            // Nomor invoice unik untuk setiap transaksi (misal: INV-20260211-001)
            $table->string('invoice_number')->unique();

            // Tanggal dan waktu transaksi dilakukan
            $table->dateTime('transaction_date');

            // Total keseluruhan nilai transaksi — decimal(15,2) untuk presisi mata uang
            $table->decimal('total_amount', 15, 2);

            // Kolom created_at dan updated_at otomatis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Hapus tabel transactions saat rollback migration
        Schema::dropIfExists('transactions');
    }
};
