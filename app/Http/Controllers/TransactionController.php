<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    /**
     * Menampilkan riwayat transaksi penjualan.
     */
    public function index(Request $request)
    {
        $query = Transaction::with('transactionDetails');

        // Feature: Pencarian berdasarkan No Invoice atau Nominal
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('total_amount', 'like', "%{$search}%");
            });
        }

        // Feature: Sorting Data
        $sortField = $request->input('sort_column', 'transaction_date');
        $sortDir   = $request->input('sort_direction', 'desc');
        $allowedSorts = ['invoice_number', 'transaction_date', 'total_amount'];

        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest('transaction_date');
        }

        $transactions = $query->get();

        // Support AJAX pagination/table updates
        if ($request->ajax()) {
            return view('transactions._table_rows', compact('transactions', 'search'))->render();
        }

        return view('transactions.index', compact('transactions', 'search', 'sortField', 'sortDir'));
    }

    /**
     * Menampilkan halaman Kasir (Point of Sales).
     */
    public function create()
    {
        // Hanya tampilkan produk yang stoknya tersedia (>0)
        $products = Product::with(['category', 'unit'])
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();
        
        return view('transactions.create', compact('products'));
    }

    /**
     * Memproses penyimpanan transaksi baru.
     * Menggunakan Database Transaction (DB::transaction) untuk menjamin integritas data (ACID).
     */
    public function store(Request $request)
    {
        // 1. Validasi Array Item
        $validated = $request->validate([
            'items'                        => 'required|array|min:1',
            'items.*.product_id'           => 'required|exists:products,id',
            'items.*.quantity'             => 'required|integer|min:1',
            'items.*.price_at_transaction' => 'required|numeric|min:0',
            'items.*.subtotal'             => 'required|numeric|min:0',
        ]);

        $transaction = null;

        // 2. Mulai Blok Transaksi Database Atomic
        // Jika ada error di tengah proses, semua perubahan akan di-rollback.
        DB::transaction(function () use ($validated, &$transaction) {
            
            // A. Buat Header Transaksi
            $transaction = Transaction::create([
                // Generate Invoice: INV-YYYYMMDD-XXXXX
                'invoice_number'   => 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5)),
                'transaction_date' => now(),
                'total_amount'     => 0, // Akan diupdate setelah hitung detail
            ]);

            $totalAmount = 0;

            // B. Proses Setiap Item Barang
            foreach ($validated['items'] as $item) {
                // Lock for update (opsional, tapi bagus untuk high concurrency) -> disini findOrFail standar
                $product = Product::findOrFail($item['product_id']);

                // Hitung profit per item
                $profit = ($product->selling_price - $product->purchase_price) * $item['quantity'];

                // Simpan Detail Transaksi
                TransactionDetail::create([
                    'transaction_id'       => $transaction->id,
                    'product_id'           => $item['product_id'],
                    'quantity'             => $item['quantity'],
                    'price_at_transaction' => $item['price_at_transaction'],
                    'subtotal'             => $item['subtotal'],
                    'profit'               => $profit,
                ]);

                // Kurangi Stok Produk
                $product->decrement('stock', $item['quantity']);
                
                // Akumulasi Total Belanja
                $totalAmount += $item['subtotal'];
            }

            // C. Update Total Nominal di Header Transaksi
            $transaction->update(['total_amount' => $totalAmount]);
        });

        // 3. Response JSON untuk Frontend (Success)
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan!',
                'transaction_id' => $transaction->id,
                'redirect_url'   => route('transactions.show', $transaction->id)
            ]);
        }

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    /**
     * Menampilkan detail struk transaksi.
     */
    public function show(Transaction $transaction)
    {
        // Load relasi detail dan produk untuk ditampilkan di struk
        $transaction->load('transactionDetails.product');
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Menghapus riwayat transaksi.
     * Note: Stok barang TIDAK otomatis kembali dalam implementasi simpel ini (Fitur Void Lanjutan).
     */
    public function destroy(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            foreach ($transaction->transactionDetails as $detail) {
                $detail->product->increment('stock', $detail->quantity);
            }
            $transaction->delete();
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus, stok dikembalikan.');
    }
}
