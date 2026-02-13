<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Menampilkan Laporan Penjualan & Profit Harian.
     * Mengelompokkan transaksi per hari dan menghitung akumulasi penjualan, modal, dan laba bersih.
     */
    public function index(Request $request)
    {
        // Default: Tampilkan data 30 hari terakhir jika tidak ada filter
        $startDate = $request->input('start_date', Carbon::today()->subDays(30)->toDateString());
        $endDate   = $request->input('end_date', Carbon::today()->toDateString());

        // 1. Query Agregasi Header Transaksi Per Tanggal
        // Menggunakan selectRaw untuk optimasi pengelompokan tanggal
        $reportData = Transaction::selectRaw('DATE(transaction_date) as date')
            ->selectRaw('SUM(total_amount) as total_sales') // Total Omset
            ->whereBetween('transaction_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupByRaw('DATE(transaction_date)') // Menggunakan Raw untuk kompabilitas SQL Strict Mode
            ->orderByRaw('DATE(transaction_date) DESC')
            ->get()
            ->map(function ($row) {
                // 2. Query Detail untuk mendapatkan Total Modal (HPP) & Profit
                // Kita perlu query ke tabel TransactionDetail karena data modal ada di sana
                $details = TransactionDetail::whereHas('transaction', function($q) use ($row) {
                    $q->whereDate('transaction_date', $row->date);
                })->get();

                // Hitung Total Modal (HPP) = Qty * Harga Beli
                // Hitung Total Profit = Sum(Profit per Item)
                $totalCost   = $details->sum(fn($d) => $d->quantity * $d->product->purchase_price);
                $totalProfit = $details->sum('profit');

                // Return objek standar untuk view
                return (object) [
                    'date'         => Carbon::parse($row->date)->translatedFormat('d M Y'),
                    'total_sales'  => $row->total_sales,
                    'total_cost'   => $totalCost,
                    'total_profit' => $totalProfit,
                ];
            });

        // 3. Hitung Grand Total (Baris paling bawah tabel)
        $grandSales  = $reportData->sum('total_sales');
        $grandCost   = $reportData->sum('total_cost');
        $grandProfit = $reportData->sum('total_profit');

        return view('reports.index', compact(
            'reportData', 'startDate', 'endDate',
            'grandSales', 'grandCost', 'grandProfit'
        ));
    }
}
