@extends('layouts.app')

@section('title', 'Transaksi Baru - Universal POS')
@section('page-title')
    <i class="bi bi-cart-check me-2 text-primary"></i>Transaksi Baru
@endsection
@section('page-subtitle', 'Point of Sale')

@section('content')

    <div class="row g-4">
        {{-- LEFT: Product Input --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-upc-scan me-2"></i>Cari & Tambah Produk
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Produk <span class="text-danger">*</span></label>
                        <select id="product_search" placeholder="Scan barcode atau ketik nama..."></select>
                    </div>

                    {{-- Info Produk --}}
                    <div id="productInfo" class="alert alert-light border d-none mb-3 py-2">
                        <div class="row text-center" style="font-size:.8rem;">
                            <div class="col-4">
                                <div class="text-muted">Harga</div>
                                <div class="fw-bold" id="infoPrice">-</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted">Stok</div>
                                <div class="fw-bold" id="infoStock">-</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted">Satuan</div>
                                <div class="fw-bold" id="infoUnit">-</div>
                            </div>
                        </div>
                    </div>

                    {{-- Qty Stepper --}}
                    <div class="mb-3">
                        <label class="form-label fw-medium">Jumlah</label>
                        <div class="input-group">
                            <button class="btn btn-outline-secondary" type="button" id="qtyMinus"><i class="bi bi-dash-lg"></i></button>
                            <input type="number" id="quantity" class="form-control text-center fw-bold" value="1" min="1" style="max-width:80px;">
                            <button class="btn btn-outline-secondary" type="button" id="qtyPlus"><i class="bi bi-plus-lg"></i></button>
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary w-100" id="btnAdd">
                        <i class="bi bi-plus-circle me-1"></i> Tambahkan ke Keranjang
                    </button>
                </div>
            </div>
        </div>

        {{-- RIGHT: Cart --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-cart3 me-2"></i>Keranjang Belanja</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary" id="cartCount">0 item</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">Produk</th>
                                    <th class="text-center" style="width:100px;">Qty</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-center pe-3" style="width:50px;"></th>
                                </tr>
                            </thead>
                            <tbody id="cartBody">
                                <tr id="emptyRow">
                                    <td colspan="5" class="text-center text-muted py-5">
                                        <i class="bi bi-cart-x fs-2 d-block mb-2"></i>
                                        Keranjang masih kosong
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-3 text-primary" id="cartTotal">Rp 0</span>
                    </div>
                    <button type="button" class="btn btn-success w-100 py-2 fw-bold" id="btnPay" disabled>
                        <i class="bi bi-check2-circle me-1"></i> Bayar
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    const productsDB = @json($products);
    let cart = [];

    // ── TomSelect ─────────────────────────────────────
    const tsProduct = new TomSelect('#product_search', {
        valueField: 'id', labelField: 'name',
        searchField: ['name', 'barcode'],
        options: productsDB, maxItems: 1, create: false,
        placeholder: 'Scan barcode atau ketik nama...',
        render: {
            option: function(data, escape) {
                const sc = data.stock < 10 ? (data.stock == 0 ? 'badge-low' : 'badge-warn') : 'badge-ok';
                const catName = data.category ? data.category.name : '-';
                const unitName = data.unit ? data.unit.name : '-';
                return '<div class="d-flex justify-content-between align-items-center py-1 px-2">' +
                    '<div><div class="fw-semibold">' + escape(data.name) + '</div>' +
                    '<small class="text-muted">' + escape(data.barcode || '-') + ' &middot; ' + escape(catName) + '</small></div>' +
                    '<span class="badge ' + sc + '" style="font-size:.7rem;">' + data.stock + ' ' + escape(unitName) + '</span></div>';
            },
            item: function(data, escape) { return '<div>' + escape(data.name) + '</div>'; }
        },
        onChange: function(val) { showInfo(val); }
    });

    function showInfo(id) {
        const box = document.getElementById('productInfo');
        if (!id) { box.classList.add('d-none'); return; }
        const p = productsDB.find(x => x.id == id);
        if (!p) { box.classList.add('d-none'); return; }
        document.getElementById('infoPrice').textContent = 'Rp ' + Number(p.selling_price).toLocaleString('id-ID');
        document.getElementById('infoStock').textContent = p.stock;
        document.getElementById('infoUnit').textContent = p.unit ? p.unit.name : '-';
        box.classList.remove('d-none');
    }

    // ── Qty Stepper (Long Press) ──────────────────────
    const qtyInput = document.getElementById('quantity');
    
    // Decrement
    setupLongPress('qtyMinus', () => {
        let val = parseInt(qtyInput.value || 0);
        if (val > 1) qtyInput.value = val - 1;
    });

    // Increment
    setupLongPress('qtyPlus', () => {
        let val = parseInt(qtyInput.value || 0);
        qtyInput.value = val + 1;
    });

    // ── Add to Cart ───────────────────────────────────
    document.getElementById('btnAdd').addEventListener('click', function() {
        const productId = tsProduct.getValue();
        const qty = parseInt(qtyInput.value);

        if (!productId) return Swal.fire({icon:'warning',text:'Pilih produk!',toast:true,position:'top-end',timer:2000,showConfirmButton:false});
        if (!qty || qty < 1) return Swal.fire({icon:'warning',text:'Jumlah minimal 1!',toast:true,position:'top-end',timer:2000,showConfirmButton:false});

        const product = productsDB.find(x => x.id == productId);
        const existing = cart.find(c => c.product_id == productId);
        const currentQty = existing ? existing.quantity : 0;

        if ((currentQty + qty) > product.stock) {
            return Swal.fire({icon:'error',title:'Stok Tidak Cukup!',text:'Tersedia: ' + product.stock + ' ' + (product.unit ? product.unit.name : '') + (currentQty > 0 ? ' (sudah ' + currentQty + ' di keranjang)' : '')});
        }

        if (existing) { existing.quantity += qty; existing.subtotal = existing.quantity * existing.price; }
        else { cart.push({ product_id: product.id, name: product.name, price: parseFloat(product.selling_price), purchase_price: parseFloat(product.purchase_price), quantity: qty, subtotal: qty * parseFloat(product.selling_price), unit: product.unit ? product.unit.name : '' }); }

        renderCart();
        tsProduct.clear(); qtyInput.value = 1;
        document.getElementById('productInfo').classList.add('d-none');
    });

    // ── Render Cart ───────────────────────────────────
    function renderCart() {
        const body = document.getElementById('cartBody');
        if (cart.length === 0) {
            body.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-cart-x fs-2 d-block mb-2"></i>Keranjang masih kosong</td></tr>';
            document.getElementById('cartTotal').textContent = 'Rp 0';
            document.getElementById('cartCount').textContent = '0 item';
            document.getElementById('btnPay').disabled = true;
            return;
        }
        let html = '', total = 0;
        cart.forEach((item, i) => {
            total += item.subtotal;
            html += '<tr><td class="ps-3"><div class="fw-semibold">' + item.name + '</div></td>' +
                '<td class="text-center"><span class="badge bg-secondary bg-opacity-10 text-dark">' + item.quantity + ' ' + item.unit + '</span></td>' +
                '<td class="text-end">Rp ' + item.price.toLocaleString('id-ID') + '</td>' +
                '<td class="text-end fw-bold">Rp ' + item.subtotal.toLocaleString('id-ID') + '</td>' +
                '<td class="text-center pe-3"><button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="removeItem(' + i + ')"><i class="bi bi-x-lg"></i></button></td></tr>';
        });
        body.innerHTML = html;
        document.getElementById('cartTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('cartCount').textContent = cart.length + ' item';
        document.getElementById('btnPay').disabled = false;
    }

    function removeItem(i) { cart.splice(i, 1); renderCart(); }

    // ── Pay (AJAX + Post-Transaction Modal) ───────────
    document.getElementById('btnPay').addEventListener('click', function() {
        if (cart.length === 0) return;

        const formData = { items: cart.map((item, i) => ({
            product_id: item.product_id,
            quantity: item.quantity,
            price_at_transaction: item.price,
            subtotal: item.subtotal
        }))};

        fetch('{{ route("transactions.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify(formData)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Transaksi Berhasil!',
                    html: '<div class="mb-2"><strong>' + data.invoice_number + '</strong></div>' +
                          '<div class="fs-5 fw-bold text-primary mb-3">Rp ' + Number(data.total_amount).toLocaleString('id-ID') + '</div>',
                    showDenyButton: true,
                    showCancelButton: true,
                    confirmButtonText: '<i class="bi bi-printer me-1"></i> Cetak Struk',
                    denyButtonText: '<i class="bi bi-whatsapp me-1"></i> Share WA',
                    cancelButtonText: '<i class="bi bi-plus-circle me-1"></i> Transaksi Baru',
                    confirmButtonColor: '#6366f1',
                    denyButtonColor: '#22c55e',
                    allowOutsideClick: false,
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Seamless print via hidden iframe — no new tab!
                        printReceipt(data.transaction_id);
                        resetPOS();
                    } else if (result.isDenied) {
                        const msg = encodeURIComponent('Struk Belanja\nInvoice: ' + data.invoice_number + '\nTotal: Rp ' + Number(data.total_amount).toLocaleString('id-ID'));
                        window.open('https://wa.me/?text=' + msg, '_blank');
                        resetPOS();
                    } else {
                        resetPOS();
                    }
                });
            }
        })
        .catch(err => { Swal.fire({icon:'error',title:'Terjadi Kesalahan',text:err.message}); });
    });

    // ── Seamless Print via Hidden Iframe ────────
    function printReceipt(transactionId) {
        let iframe = document.getElementById('printFrame');
        if (!iframe) {
            iframe = document.createElement('iframe');
            iframe.id = 'printFrame';
            iframe.style.cssText = 'position:fixed;width:0;height:0;border:none;left:-9999px;';
            document.body.appendChild(iframe);
        }
        iframe.src = '/transactions/' + transactionId + '?receipt=1';
    }

    function resetPOS() {
        cart = [];
        renderCart();
        tsProduct.clear();
        qtyInput.value = 1;
        document.getElementById('productInfo').classList.add('d-none');
    }
</script>
@endpush
