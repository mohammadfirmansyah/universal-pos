{{-- Standalone receipt page for iframe printing --}}
@php
    $storeName    = App\Models\Setting::get('store_name', 'Toko Retail Jaya');
    $storeAddress = App\Models\Setting::get('store_address', 'Jl. Raya Makmur No. 123');
    $storePhone   = App\Models\Setting::get('store_phone', '0812-3456-7890');
    $paperSize    = App\Models\Setting::get('paper_size', '58');
    $bodyWidth    = $paperSize == '80' ? '80mm' : '58mm';
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk {{ $transaction->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            width: {{ $bodyWidth }};
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            color: #000;
            padding: 5mm;
        }
        .text-center { text-align: center; }
        .d-flex { display: flex; justify-content: space-between; }
        .fw-bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 6px 0; }
        .store-name { font-size: 16px; font-weight: bold; }
        .total-row { font-size: 14px; font-weight: bold; }
        .item { margin-bottom: 4px; }
        .barcode-strip { display: inline-block; background: #000; height: 28px; width: 75%; opacity: .8; }
        .barcode-text { font-size: 9px; letter-spacing: 4px; }
        @media print { @page { margin: 0; size: auto; } }
    </style>
</head>
<body>
    <div class="text-center" style="margin-bottom:8px;">
        <div class="store-name">{{ strtoupper($storeName) }}</div>
        <div>{{ $storeAddress }}</div>
        <div>Telp: {{ $storePhone }}</div>
    </div>

    <div class="divider"></div>

    <div>
        <div class="d-flex"><span>No:</span><span class="fw-bold">{{ $transaction->invoice_number }}</span></div>
        <div class="d-flex"><span>Tgl:</span><span>{{ \Carbon\Carbon::parse($transaction->transaction_date)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</span></div>
    </div>

    <div class="divider"></div>

    <div>
        @foreach($transaction->transactionDetails as $d)
            <div class="item">
                <div class="fw-bold">{{ $d->product->name }}</div>
                <div class="d-flex">
                    <span>{{ $d->quantity }} x {{ number_format($d->price_at_transaction, 0, ',', '.') }}</span>
                    <span>{{ number_format($d->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="divider"></div>

    <div class="d-flex total-row">
        <span>TOTAL</span>
        <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
    </div>

    <div class="divider" style="margin:8px 0;"></div>

    <div class="text-center">
        <p style="margin:0;">Terima kasih atas kunjungan Anda!</p>
    </div>

    <div class="text-center" style="margin-top:8px;">
        <div class="barcode-strip"></div>
        <div class="barcode-text">{{ $transaction->invoice_number }}</div>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() { window.print(); }, 300);
        };
    </script>
</body>
</html>
