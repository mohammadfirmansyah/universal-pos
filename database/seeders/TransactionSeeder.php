<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada produk minimal 1
        $product = Product::first();
        if (!$product) {
            $this->command->info('Tidak ada produk, skipping transaction seeding.');
            return;
        }

        // Buat 1 Dummy Transaksi
        $transaction = Transaction::create([
            'invoice_number'   => 'INV-DEMO-' . rand(1000, 9999),
            'transaction_date' => now(),
            'total_amount'     => 150000
        ]);

        // Buat 2 Item Detail untuk Transaksi ini
        // Item 1
        TransactionDetail::create([
            'transaction_id'       => $transaction->id,
            'product_id'           => $product->id,
            'quantity'             => 2,
            'price_at_transaction' => 50000,
            'subtotal'             => 100000,
            'profit'               => 10000 // Dummy profit
        ]);

        // Item 2 (Gunakan produk yang sama atau beda jika ada)
        TransactionDetail::create([
            'transaction_id'       => $transaction->id,
            'product_id'           => $product->id,
            'quantity'             => 1,
            'price_at_transaction' => 50000,
            'subtotal'             => 50000,
            'profit'               => 5000 // Dummy profit
        ]);
        
        $this->command->info('Dummy transaction created. ID: ' . $transaction->id);
    }
}
