<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard.
     * Halaman ini memuat ringkasan statistik dan grafik profit mingguan.
     */
    public function index()
    {
        // 1. Hitung total produk aktif
        $totalProducts = Product::count();

        // 2. Hitung produk dengan stok menipis (< 10)
        $lowStockCount = Product::where('stock', '<', 10)->count();

        // 3. Hitung Keuntungan Hari Ini (Profit Bersih)
        // Menggunakan whereHas untuk memfilter detail transaksi berdasarkan tanggal hari ini
        $todayProfit = TransactionDetail::whereHas('transaction', function ($q) {
            $q->whereDate('transaction_date', today());
        })->sum('profit');

        // 4. Ambil daftar produk stok rendah untuk tabel peringatan
        // Menggunakan Eager Loading (with) untuk performa query
        $lowStockProducts = Product::with(['category', 'unit'])
            ->where('stock', '<', 10)
            ->orderBy('stock', 'asc')
            ->take(10)
            ->get();

        // 5. Persiapkan Data untuk Grafik Profit (7 Hari Terakhir)
        $chartLabels = [];
        $chartData   = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            
            // Format label tanggal (contoh: 12 Feb)
            $chartLabels[] = $date->translatedFormat('d M');
            
            // Hitung total profit pada tanggal tersebut
            $profit = TransactionDetail::whereHas('transaction', function ($q) use ($date) {
                $q->whereDate('transaction_date', $date);
            })->sum('profit');
            
            $chartData[] = (float) $profit;
        }

        return view('dashboard.index', compact(
            'totalProducts', 
            'lowStockCount', 
            'todayProfit', 
            'lowStockProducts', 
            'chartLabels', 
            'chartData'
        ));
    }
}
