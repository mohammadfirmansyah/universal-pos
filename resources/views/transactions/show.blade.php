@extends('layouts.app')

@section('title', 'Detail Transaksi - UniversalPOS')
@section('page-title')
    <i class="bi bi-receipt me-2 text-primary"></i>Detail Transaksi
@endsection
@section('page-subtitle', $transaction->invoice_number)

@section('page-actions')
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')
    <div class="row g-4">
        {{-- LEFT: Detail Table --}}
        <div class="col-lg-7 no-print">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-list-check me-2"></i>Rincian Item</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ $transaction->transactionDetails->count() }} item</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">#</th>
                                    <th>Produk</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end pe-3">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaction->transactionDetails as $i => $d)
                                    <tr>
                                        <td class="ps-3 text-muted">{{ $i + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $d->product->name }}</div>
                                            <small class="text-muted">{{ $d->product->barcode ?? '-' }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary bg-opacity-10 text-dark">{{ $d->quantity }} {{ $d->product->unit->name ?? '' }}</span>
                                        </td>
                                        <td class="text-end">Rp {{ number_format($d->price_at_transaction, 0, ',', '.') }}</td>
                                        <td class="text-end pe-3 fw-bold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-light">
                                    <td colspan="4" class="text-end fw-bold py-3">TOTAL</td>
                                    <td class="text-end pe-3 fw-bold py-3 text-primary fs-5">
                                        Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Receipt Preview & Actions --}}
        <div class="col-lg-5">
            <div class="card mb-4 no-print">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase fw-bold small mb-3">
                        <i class="bi bi-printer me-1"></i>Aksi Struk
                    </h6>
                    <div class="d-grid gap-2">
                        <button onclick="window.print()" class="btn btn-primary">
                            <i class="bi bi-printer me-2"></i>Cetak Struk (Thermal)
                        </button>
                        <button id="btnDownload" class="btn btn-outline-success">
                            <i class="bi bi-download me-2"></i>Download Gambar
                        </button>
                        @php
                            $waMsg = urlencode("Struk Belanja\nInvoice: {$transaction->invoice_number}\nTotal: Rp " . number_format($transaction->total_amount, 0, ',', '.') . "\nTanggal: " . \Carbon\Carbon::parse($transaction->transaction_date)->timezone('Asia/Jakarta')->format('d/m/Y H:i'));
                        @endphp
                        <a href="https://wa.me/?text={{ $waMsg }}" target="_blank" class="btn btn-success">
                            <i class="bi bi-whatsapp me-2"></i>Share via WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <div class="card border-0" style="background:#e5e7eb;">
                <div class="card-body d-flex justify-content-center py-4">
                    @include('transactions.receipt', ['transaction' => $transaction])
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    @media print {
        body * { visibility: hidden; }
        #receipt-area, #receipt-area * { visibility: visible; }
        #receipt-area {
            position: absolute; left: 0; top: 0;
            width: 100%; max-width: none !important;
            box-shadow: none !important; margin: 0; padding: 5mm;
        }
        @php
            $paperSize = App\Models\Setting::get('paper_size', '58');
        @endphp
        @if($paperSize == '80')
            body { width: 80mm; }
        @else
            body { width: 58mm; }
        @endif
        @page { margin: 0; size: auto; }
    }
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('btnDownload').addEventListener('click', function() {
        const el = document.getElementById('receipt-area');
        html2canvas(el, { scale: 2, backgroundColor: '#ffffff', useCORS: true }).then(canvas => {
            const link = document.createElement('a');
            link.download = '{{ $transaction->invoice_number }}.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        });
    });
</script>
@endpush
