@extends('layouts.app')

@section('title', 'Laporan - Universal POS')
@section('page-title')
    <i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Laporan
@endsection
@section('page-subtitle', 'Analisis penjualan dan profit')

@section('content')

    {{-- Filter Card --}}
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('reports.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-medium">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#eef2ff;color:#6366f1;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold">Rp {{ number_format($grandSales, 0, ',', '.') }}</div>
                        <div class="text-muted small fw-medium">Total Penjualan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef2f2;color:#ef4444;">
                        <i class="bi bi-tags"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold">Rp {{ number_format($grandCost, 0, ',', '.') }}</div>
                        <div class="text-muted small fw-medium">Total Modal</div>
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
                        <div class="fs-4 fw-bold text-success">Rp {{ number_format($grandProfit, 0, ',', '.') }}</div>
                        <div class="text-muted small fw-medium">
                            <i class="bi bi-graph-up-arrow me-1"></i>Laba Bersih
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-header">
            <i class="bi bi-table me-2"></i>Rincian per Hari
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Tanggal</th>
                            <th class="text-end">Total Penjualan</th>
                            <th class="text-end">Total Modal</th>
                            <th class="text-end pe-3">Laba Bersih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData as $row)
                            <tr>
                                <td class="ps-3 fw-medium">{{ $row->date }}</td>
                                <td class="text-end">Rp {{ number_format($row->total_sales, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($row->total_cost, 0, ',', '.') }}</td>
                                <td class="text-end pe-3 fw-bold {{ $row->total_profit >= 0 ? 'text-success' : 'text-danger' }}">
                                    Rp {{ number_format($row->total_profit, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Tidak ada data pada rentang tanggal ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($reportData->count() > 0)
                        <tfoot>
                            <tr class="bg-light fw-bold">
                                <td class="ps-3">TOTAL</td>
                                <td class="text-end">Rp {{ number_format($grandSales, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($grandCost, 0, ',', '.') }}</td>
                                <td class="text-end pe-3 text-success">Rp {{ number_format($grandProfit, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
@endsection
