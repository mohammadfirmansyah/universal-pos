<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model Product merepresentasikan data barang/item yang dijual
class Product extends Model
{
    // Daftar kolom yang aman untuk mass-assignment
    protected $fillable = [
        'barcode',       // Kode unik produk (bisa null)
        'name',          // Nama produk
        'category_id',   // FK ke tabel categories
        'unit_id',       // FK ke tabel units
        'stock',         // Stok saat ini
        'purchase_price',// Harga beli (HPP)
        'selling_price', // Harga jual ke customer
    ];

    // Konversi tipe data otomatis saat diakses
    protected function casts(): array
    {
        return [
            'stock'          => 'integer',
            'purchase_price' => 'decimal:2',
            'selling_price'  => 'decimal:2',
        ];
    }

    // Relasi ke Model Category (Setiap produk memiliki satu kategori)
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke Model Unit (Setiap produk memiliki satu satuan)
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    // Relasi ke Detail Transaksi (Produk bisa ada di banyak detail transaksi)
    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
