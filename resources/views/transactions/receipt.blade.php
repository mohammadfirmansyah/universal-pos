{{-- Partial: Thermal Receipt Layout --}}
@php
    $storeName    = App\Models\Setting::get('store_name', 'Toko Retail Jaya');
    $storeAddress = App\Models\Setting::get('store_address', 'Jl. Raya Makmur No. 123');
    $storePhone   = App\Models\Setting::get('store_phone', '0812-3456-7890');
    $paperSize    = App\Models\Setting::get('paper_size', '58');
    $receiptWidth = $paperSize == '80' ? '380px' : '320px';
@endphp
<div id="receipt-area" class="bg-white p-3 mx-auto" style="max-width:{{ $receiptWidth }}; font-family:'Courier New',Courier,monospace; color:#000;">

    {{-- Header Toko (Dynamic from Settings DB) --}}
    <div class="text-center mb-2">
        <div style="font-size:16px; font-weight:bold;">{{ strtoupper($storeName) }}</div>
        <div style="font-size:11px;">{{ $storeAddress }}</div>
        <div style="font-size:11px;">Telp: {{ $storePhone }}</div>
    </div>

    <div style="border-top:1px dashed #000; margin:6px 0;"></div>

    <div style="font-size:11px;">
        <div class="d-flex justify-content-between">
            <span>No:</span>
            <span style="font-weight:bold;">{{ $transaction->invoice_number }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Tgl:</span>
            <span>{{ \Carbon\Carbon::parse($transaction->transaction_date)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</span>
        </div>
    </div>

    <div style="border-top:1px dashed #000; margin:6px 0;"></div>

    <div style="font-size:11px;">
        @foreach($transaction->transactionDetails as $d)
            <div style="margin-bottom:4px;">
                <div style="font-weight:bold;">{{ $d->product->name }}</div>
                <div class="d-flex justify-content-between">
                    <span>{{ $d->quantity }} x {{ number_format($d->price_at_transaction, 0, ',', '.') }}</span>
                    <span>{{ number_format($d->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div style="border-top:1px dashed #000; margin:6px 0;"></div>

    <div class="d-flex justify-content-between" style="font-size:14px; font-weight:bold;">
        <span>TOTAL</span>
        <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
    </div>

    <div style="border-top:1px dashed #000; margin:8px 0;"></div>

    <div class="text-center" style="font-size:10px;">
        <p style="margin:0;">Terima kasih atas kunjungan Anda!</p>
    </div>

    <div class="text-center mt-2">
        <div style="display:inline-block; background:#000; height:28px; width:75%; opacity:.8;"></div>
        <div style="font-size:9px; letter-spacing:4px;">{{ $transaction->invoice_number }}</div>
    </div>
</div>
