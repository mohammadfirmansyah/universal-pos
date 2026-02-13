@extends('layouts.app')

@section('title', 'Daftar Produk - UniversalPOS')
@section('page-title')
    <i class="bi bi-box-seam me-2 text-primary"></i>Manajemen Produk
@endsection
@section('page-subtitle', 'Kelola semua produk di toko Anda')

@section('page-actions')
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>
@endsection

@section('content')

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#eef2ff;color:#6366f1;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold">{{ $products->count() }}</div>
                        <div class="text-muted small fw-medium">Total Produk</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#ecfdf5;color:#10b981;">
                        <i class="bi bi-layers"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold">{{ number_format($products->sum('stock')) }}</div>
                        <div class="text-muted small fw-medium">Total Stok</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef2f2;color:#ef4444;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold">{{ $products->where('stock', '<', 10)->count() }}</div>
                        <div class="text-muted small fw-medium">Perlu Restock</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef3c7;color:#d97706;">
                        <i class="bi bi-tags"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold">{{ $categories->count() }}</div>
                        <div class="text-muted small fw-medium">Kategori</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="bi bi-table me-2"></i>Daftar Produk <span id="productCount" class="text-muted small">({{ $products->count() }} item)</span></span>
            {{-- Live Search --}}
            <div class="d-flex gap-2" style="max-width:320px;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari produk..."
                           value="{{ $search ?? '' }}" style="font-size:.8rem;" autocomplete="off">
                    <button type="button" id="clearSearch" class="btn btn-outline-secondary btn-sm {{ empty($search) ? 'd-none' : '' }}">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                    <table class="table table-hover mb-0" id="productTable">
                        <thead>
                            <tr>
                                <th class="ps-3 sortable" data-sort="barcode" role="button">
                                    Barcode <i class="bi bi-chevron-expand sort-icon" style="font-size:.6rem;opacity:.4;"></i>
                                </th>
                                <th class="sortable" data-sort="name" role="button">
                                    Nama Produk <i class="bi bi-chevron-expand sort-icon" style="font-size:.6rem;opacity:.4;"></i>
                                </th>
                                <th class="sortable" data-sort="category" role="button">
                                    Kategori <i class="bi bi-chevron-expand sort-icon" style="font-size:.6rem;opacity:.4;"></i>
                                </th>
                                <th class="text-center sortable" data-sort="stock" role="button">
                                    Stok <i class="bi bi-chevron-expand sort-icon" style="font-size:.6rem;opacity:.4;"></i>
                                </th>
                                <th>Satuan</th>
                                <th class="text-end sortable" data-sort="purchase_price" role="button">
                                    H. Beli <i class="bi bi-chevron-expand sort-icon" style="font-size:.6rem;opacity:.4;"></i>
                                </th>
                                <th class="text-end sortable" data-sort="selling_price" role="button">
                                    H. Jual <i class="bi bi-chevron-expand sort-icon" style="font-size:.6rem;opacity:.4;"></i>
                                </th>
                                <th class="text-center pe-3" style="width:60px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @include('products._table_rows')
                        </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    const baseUrl     = "{{ route('products.index') }}";
    const searchInput = document.getElementById('searchInput');
    const clearBtn    = document.getElementById('clearSearch');
    const tableBody   = document.getElementById('tableBody');
    let debounceTimer = null;
    let currentSort   = '{{ $sortField ?? "created_at" }}';
    let currentDir    = '{{ $sortDir ?? "desc" }}';

    // ── Debounced Search ─────────────────────────
    searchInput.addEventListener('input', function() {
        clearBtn.classList.toggle('d-none', this.value === '');
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fetchTable(), 500);
    });

    clearBtn.addEventListener('click', function() {
        searchInput.value = '';
        clearBtn.classList.add('d-none');
        fetchTable();
        searchInput.focus();
    });

    // ── Sortable Headers ─────────────────────────
    document.querySelectorAll('.sortable').forEach(th => {
        th.style.cursor = 'pointer';
        th.addEventListener('click', function() {
            const field = this.dataset.sort;
            if (currentSort === field) {
                currentDir = currentDir === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort = field;
                currentDir  = 'asc';
            }
            updateSortIcons();
            fetchTable();
        });
    });

    function updateSortIcons() {
        document.querySelectorAll('.sortable').forEach(th => {
            const icon = th.querySelector('.sort-icon');
            if (th.dataset.sort === currentSort) {
                icon.className = 'bi sort-icon ' + (currentDir === 'asc' ? 'bi-sort-up' : 'bi-sort-down');
                icon.style.opacity = '1';
            } else {
                icon.className = 'bi bi-chevron-expand sort-icon';
                icon.style.opacity = '.4';
            }
        });
    }

    // ── AJAX Fetch ───────────────────────────────
    function fetchTable() {
        const params = new URLSearchParams({
            search:         searchInput.value,
            sort_column:    currentSort,
            sort_direction: currentDir
        });

        tableBody.style.opacity = '.5';

        fetch(`${baseUrl}?${params}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.text())
        .then(html => {
            tableBody.innerHTML = html;
            tableBody.style.opacity = '1';
            // Update visible count
            const rows = tableBody.querySelectorAll('tr:not(:only-child)');
            const count = tableBody.querySelector('td[colspan]') ? 0 : rows.length;
            document.getElementById('productCount').textContent = `(${count} item)`;
        })
        .catch(() => { tableBody.style.opacity = '1'; });
    }

    // Init sort icons
    updateSortIcons();
})();
</script>
@endpush
