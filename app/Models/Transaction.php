<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model Transaction merepresentasikan Header Transaksi Penjualan
// Menyimpan informasi umum seperti nomor invoice, tanggal, dan total belanja & total modal
class Transaction extends Model
{
    // Daftar kolom untuk mass-assignment
    protected $fillable = [
        'invoice_number',   // Nomor unik invoice (cth: TRX-20231001-001)
        'transaction_date', // Tanggal transaksi terjadi
        'total_amount',     // Total nominal penjualan (Revenue)
        'total_modal',      // Total modal (HPP) untuk perhitungan profit
        'profit',           // Keuntungan bersih (Revenue - HPP)
    ];

    // Konversi tipe data
    protected function casts(): array
    {
        return [
            'transaction_date' => 'datetime',
            'total_amount'     => 'decimal:2',
            'total_modal'      => 'decimal:2',
            'profit'           => 'decimal:2',
        ];
    }

    // Relasi One-to-Many ke Detail Transaksi
    // Satu transaksi memiliki banyak baris item (TransactionDetail)
    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
