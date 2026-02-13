<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model TransactionDetail mencatat setiap item barang dalam sebuah transaksi.
// Ini mirip dengan tabel pivot tetapi dengan data tambahan (snapshot harga).
class TransactionDetail extends Model
{
    // Kolom yang dapat diisi
    protected $fillable = [
        'transaction_id',       // ID Header Transaksi
        'product_id',           // ID Produk yang dibeli
        'quantity',             // Jumlah barang
        'price_at_transaction', // Harga Jual saat transaksi terjadi (Snapshot Price)
        'purchase_price',       // Modal saat transaksi (Snapshot Cost)
        'subtotal',             // quantity * price_at_transaction
        'profit',               // subtotal - (quantity * purchase_price)
    ];

    // Casting tipe data angka untuk presisi
    protected function casts(): array
    {
        return [
            'quantity'             => 'integer',
            'price_at_transaction' => 'decimal:2',
            'purchase_price'       => 'decimal:2', // Tambahan casting
            'subtotal'             => 'decimal:2',
            'profit'               => 'decimal:2',
        ];
    }

    // Relasi balik ke Header Transaksi
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    // Relasi balik ke Produk (Untuk mengambil nama produk, kategori, dll)
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
