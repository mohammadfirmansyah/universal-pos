@extends('layouts.app')

@section('title', 'Dashboard - Universal POS')
@section('page-title')
    <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard
@endsection
@section('page-subtitle', 'Ringkasan performa toko hari ini')

@section('content')

    {{-- Stat Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#eef2ff;color:#6366f1;">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold">{{ number_format($totalProducts) }}</div>
                        <div class="text-muted small fw-medium">Total Produk</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef2f2;color:#ef4444;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold">{{ number_format($lowStockCount) }}</div>
                        <div class="text-muted small fw-medium">
                            <i class="bi bi-arrow-repeat me-1"></i>Perlu Restock
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#ecfdf5;color:#10b981;">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold">Rp {{ number_format($todayProfit, 0, ',', '.') }}</div>
                        <div class="text-muted small fw-medium">
                            <i class="bi bi-graph-up-arrow me-1"></i>Keuntungan Hari Ini
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart + Low Stock --}}
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-graph-up me-2"></i>Profit 7 Hari Terakhir</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ count($chartLabels) }} Hari</span>
                </div>
                <div class="card-body">
                    <canvas id="profitChart" height="280"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Perlu Restock</span>
                    <span class="badge bg-danger bg-opacity-10 text-danger">{{ $lowStockProducts->count() }}</span>
                </div>
                <div class="card-body p-0">
                    @forelse($lowStockProducts as $product)
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                            <div>
                                <div class="fw-semibold" style="font-size:.85rem;">{{ $product->name }}</div>
                                <small class="text-muted">{{ $product->category->name ?? '-' }}</small>
                            </div>
                            <span class="badge {{ $product->stock == 0 ? 'badge-low' : 'badge-warn' }}">
                                {{ $product->stock }} {{ $product->unit->name ?? '' }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-check-circle fs-2 d-block mb-2 text-success"></i>
                            Semua stok aman!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('profitChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Profit (Rp)',
                data: @json($chartData),
                backgroundColor: 'rgba(99,102,241,.55)',
                borderColor: '#6366f1',
                borderWidth: 1,
                borderRadius: 6,
                hoverBackgroundColor: '#6366f1'
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false },
                tooltip: { callbacks: { label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID') } }
            },
            scales: {
                y: { beginAtZero: true,
                    ticks: { callback: v => 'Rp ' + (v/1000) + 'k', font:{size:11} },
                    grid: { color:'#f1f5f9' }
                },
                x: { ticks:{font:{size:11}}, grid:{display:false} }
            }
        }
    });
</script>
@endpush
