@extends('layouts.app')

@section('title', 'Riwayat Transaksi - UniversalPOS')
@section('page-title')
    <i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Transaksi
@endsection
@section('page-subtitle', 'Semua transaksi yang pernah dilakukan')

@section('page-actions')
    <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i> Transaksi Baru
    </a>
@endsection

@section('content')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="bi bi-receipt me-2"></i>Daftar Transaksi <span id="trxCount" class="text-muted small">({{ $transactions->count() }} data)</span></span>
            {{-- Live Search --}}
            <div class="d-flex gap-2" style="max-width:320px;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari invoice..."
                           value="{{ $search ?? '' }}" style="font-size:.8rem;" autocomplete="off">
                    <button type="button" id="clearSearch" class="btn btn-outline-secondary btn-sm {{ empty($search) ? 'd-none' : '' }}">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                    <table class="table table-hover mb-0" id="trxTable">
                        <thead>
                            <tr>
                                <th class="ps-3 sortable" data-sort="invoice_number" role="button">
                                    No. Invoice <i class="bi bi-chevron-expand sort-icon" style="font-size:.6rem;opacity:.4;"></i>
                                </th>
                                <th class="sortable" data-sort="transaction_date" role="button">
                                    Waktu <i class="bi bi-chevron-expand sort-icon" style="font-size:.6rem;opacity:.4;"></i>
                                </th>
                                <th class="text-center">Jumlah Item</th>
                                <th class="text-end sortable" data-sort="total_amount" role="button">
                                    Total <i class="bi bi-chevron-expand sort-icon" style="font-size:.6rem;opacity:.4;"></i>
                                </th>
                                <th class="text-center pe-3" style="width:60px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @include('transactions._table_rows')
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

    const baseUrl     = "{{ route('transactions.index') }}";
    const searchInput = document.getElementById('searchInput');
    const clearBtn    = document.getElementById('clearSearch');
    const tableBody   = document.getElementById('tableBody');
    let debounceTimer = null;
    let currentSort   = '{{ $sortField ?? "transaction_date" }}';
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
            const rows = tableBody.querySelectorAll('tr:not(:only-child)');
            const count = tableBody.querySelector('td[colspan]') ? 0 : rows.length;
            document.getElementById('trxCount').textContent = `(${count} data)`;
        })
        .catch(() => { tableBody.style.opacity = '1'; });
    }

    // Init sort icons
    updateSortIcons();
})();
</script>
@endpush
