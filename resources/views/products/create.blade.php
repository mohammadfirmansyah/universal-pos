@extends('layouts.app')

@section('title', 'Tambah Produk - UniversalPOS')
@section('page-title')
    <i class="bi bi-box-seam me-2 text-primary"></i>Tambah Produk
@endsection
@section('page-subtitle', 'Isi data produk baru')

@section('page-actions')
    <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header"><i class="bi bi-plus-circle me-2"></i>Form Produk Baru</div>
                <div class="card-body p-4">
                    <form action="{{ route('products.store') }}" method="POST" id="productForm">
                        @csrf

                        {{-- Group 1: Informasi Dasar (2 Col x 2 Row) --}}
                        <div class="row g-3 mb-3">
                            {{-- Baris 1 --}}
                            <div class="col-md-6">
                                <label for="barcode" class="form-label fw-medium">Barcode / Kode Produk</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-muted"><i class="bi bi-upc-scan"></i></span>
                                    <input type="text" name="barcode" id="barcode" class="form-control @error('barcode') is-invalid @enderror" value="{{ old('barcode') }}" placeholder="Scan atau ketik manual..." autofocus>
                                </div>
                                @error('barcode')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-medium">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Beras Premium 5kg">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Baris 2 --}}
                            <div class="col-md-6">
                                <label for="category_id" class="form-label fw-medium">Kategori <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">Pilih kategori...</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="unit_id" class="form-label fw-medium">Satuan <span class="text-danger">*</span></label>
                                <select name="unit_id" id="unit_id" class="form-select @error('unit_id') is-invalid @enderror">
                                    <option value="">Pilih satuan...</option>
                                    @foreach($units as $u)
                                        <option value="{{ $u->id }}" {{ old('unit_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                    @endforeach
                                </select>
                                @error('unit_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Group 2: Stok & Harga (1 Row x 3 Col) --}}
                        <div class="row g-3 mb-4">
                            {{-- Stok Awal (Stepper) --}}
                            <div class="col-md-4">
                                <label for="stock" class="form-label fw-medium">Stok Awal <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <button type="button" class="btn btn-outline-secondary btn-step-decrease"><i class="bi bi-dash"></i></button>
                                    <input type="number" name="stock" id="stock" class="form-control text-center input-number @error('stock') is-invalid @enderror" value="{{ old('stock', 0) }}" min="0">
                                    <button type="button" class="btn btn-outline-secondary btn-step-increase"><i class="bi bi-plus"></i></button>
                                </div>
                                @error('stock')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            {{-- Harga Beli --}}
                            <div class="col-md-4">
                                <label for="purchase_price" class="form-label fw-medium">Harga Beli (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">Rp</span>
                                    <input type="number" name="purchase_price" id="purchase_price" class="form-control @error('purchase_price') is-invalid @enderror" value="{{ old('purchase_price') }}" placeholder="50.000">
                                </div>
                                @error('purchase_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="selling_price_display" class="form-label fw-medium">Harga Jual (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="selling_price_display"
                                           class="form-control currency-input @error('selling_price') is-invalid @enderror"
                                           value="{{ old('selling_price') ? number_format(old('selling_price'), 0, '', '.') : '' }}"
                                           placeholder="55.000" inputmode="numeric">
                                </div>
                                <input type="hidden" name="selling_price" id="selling_price" value="{{ old('selling_price') }}">
                                @error('selling_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Margin Preview --}}
                        <div class="alert alert-light border py-2 mb-4" id="marginPreview" style="display:none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small"><i class="bi bi-calculator me-1"></i>Perkiraan Margin:</span>
                                <span class="fw-bold" id="marginValue">-</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('products.index') }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i> Simpan Produk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // TomSelect for category & unit
    new TomSelect('#category_id', { sortField: {field:'text',direction:'asc'}, placeholder:'Pilih kategori...' });
    new TomSelect('#unit_id', { sortField: {field:'text',direction:'asc'}, placeholder:'Pilih satuan...' });

    // Qty Stepper
    function stepInput(id, delta) {
        const el = document.getElementById(id);
        el.value = Math.max(0, parseInt(el.value || 0) + delta);
    }

    // Currency Formatter (Thousand Separator)
    document.querySelectorAll('.currency-input').forEach(input => {
        input.addEventListener('input', function() {
            let val = this.value.replace(/\D/g, '');
            this.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            // Update hidden input
            const hiddenId = this.id.replace('_display', '');
            document.getElementById(hiddenId).value = val;

            updateMargin();
        });
    });

    // Margin Preview
    function updateMargin() {
        const buy  = parseInt(document.getElementById('purchase_price').value) || 0;
        const sell = parseInt(document.getElementById('selling_price').value) || 0;
        const preview = document.getElementById('marginPreview');
        const mValue  = document.getElementById('marginValue');

        if (buy > 0 && sell > 0) {
            const margin = sell - buy;
            const pct = ((margin / buy) * 100).toFixed(1);
            mValue.innerHTML = (margin >= 0 ? '+' : '') + 'Rp ' + margin.toLocaleString('id-ID') +
                ' <small class="text-muted">(' + pct + '%)</small>';
            mValue.style.color = margin >= 0 ? '#16a34a' : '#ef4444';
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    }

    // On Submit: Ensure hidden fields have clean values
    document.getElementById('productForm').addEventListener('submit', function() {
        ['purchase_price', 'selling_price'].forEach(id => {
            const el = document.getElementById(id);
            el.value = el.value.replace(/\D/g, '');
        });
    });
</script>
@endpush
