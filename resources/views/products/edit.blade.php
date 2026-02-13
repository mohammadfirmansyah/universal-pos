@extends('layouts.app')

@section('title', 'Edit Produk - UniversalPOS')
@section('page-title')
    <i class="bi bi-box-seam me-2 text-primary"></i>Edit Produk
@endsection
@section('page-subtitle', $product->name)

@section('page-actions')
    <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header"><i class="bi bi-pencil-square me-2"></i>Edit Produk</div>
                <div class="card-body p-4">
                    <form action="{{ route('products.update', $product) }}" method="POST" id="productForm">
                        @csrf @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label for="barcode" class="form-label fw-medium">Barcode <span class="text-muted fw-normal">(opsional)</span></label>
                                <input type="text" name="barcode" id="barcode"
                                       class="form-control @error('barcode') is-invalid @enderror"
                                       value="{{ old('barcode', $product->barcode) }}" placeholder="Scan atau ketik barcode">
                                @error('barcode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-8">
                                <label for="name" class="form-label fw-medium">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $product->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="category_id" class="form-label fw-medium">Kategori <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">Pilih kategori...</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="unit_id" class="form-label fw-medium">Satuan <span class="text-danger">*</span></label>
                                <select name="unit_id" id="unit_id" class="form-select @error('unit_id') is-invalid @enderror">
                                    <option value="">Pilih satuan...</option>
                                    @foreach($units as $u)
                                        <option value="{{ $u->id }}" {{ old('unit_id', $product->unit_id) == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                    @endforeach
                                </select>
                                @error('unit_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label for="stock" class="form-label fw-medium">Stok <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary" type="button" onclick="stepInput('stock',-1)"><i class="bi bi-dash-lg"></i></button>
                                    <input type="number" name="stock" id="stock"
                                           class="form-control text-center fw-bold @error('stock') is-invalid @enderror"
                                           value="{{ old('stock', $product->stock) }}" min="0" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="stepInput('stock',1)"><i class="bi bi-plus-lg"></i></button>
                                </div>
                                @error('stock')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="purchase_price_display" class="form-label fw-medium">Harga Beli (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="purchase_price_display"
                                           class="form-control currency-input @error('purchase_price') is-invalid @enderror"
                                           value="{{ number_format(old('purchase_price', $product->purchase_price), 0, '', '.') }}"
                                           placeholder="50.000" inputmode="numeric">
                                </div>
                                <input type="hidden" name="purchase_price" id="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}">
                                @error('purchase_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="selling_price_display" class="form-label fw-medium">Harga Jual (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="selling_price_display"
                                           class="form-control currency-input @error('selling_price') is-invalid @enderror"
                                           value="{{ number_format(old('selling_price', $product->selling_price), 0, '', '.') }}"
                                           placeholder="55.000" inputmode="numeric">
                                </div>
                                <input type="hidden" name="selling_price" id="selling_price" value="{{ old('selling_price', $product->selling_price) }}">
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
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-check-lg me-1"></i> Update Produk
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
    new TomSelect('#category_id', { sortField:{field:'text',direction:'asc'}, placeholder:'Pilih kategori...' });
    new TomSelect('#unit_id', { sortField:{field:'text',direction:'asc'}, placeholder:'Pilih satuan...' });

    function stepInput(id, delta) {
        const el = document.getElementById(id);
        el.value = Math.max(0, parseInt(el.value || 0) + delta);
    }

    document.querySelectorAll('.currency-input').forEach(input => {
        input.addEventListener('input', function() {
            let val = this.value.replace(/\D/g, '');
            this.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            const hiddenId = this.id.replace('_display', '');
            document.getElementById(hiddenId).value = val;
            updateMargin();
        });
    });

    function updateMargin() {
        const buy = parseInt(document.getElementById('purchase_price').value) || 0;
        const sell = parseInt(document.getElementById('selling_price').value) || 0;
        const preview = document.getElementById('marginPreview');
        const mValue = document.getElementById('marginValue');
        if (buy > 0 && sell > 0) {
            const margin = sell - buy;
            const pct = ((margin / buy) * 100).toFixed(1);
            mValue.innerHTML = (margin >= 0 ? '+' : '') + 'Rp ' + margin.toLocaleString('id-ID') + ' <small class="text-muted">(' + pct + '%)</small>';
            mValue.style.color = margin >= 0 ? '#16a34a' : '#ef4444';
            preview.style.display = 'block';
        } else { preview.style.display = 'none'; }
    }
    updateMargin();

    document.getElementById('productForm').addEventListener('submit', function() {
        ['purchase_price','selling_price'].forEach(id => {
            const el = document.getElementById(id);
            el.value = el.value.replace(/\D/g, '');
        });
    });
</script>
@endpush
