@extends('layouts.app')

@section('title', 'Pengaturan - UniversalPOS')
@section('page-title')
    <i class="bi bi-gear me-2 text-primary"></i>Pengaturan
@endsection
@section('page-subtitle', 'Kelola informasi toko, kategori, dan satuan')

@section('content')
    <div class="row g-4">

        {{-- LEFT: Store Settings --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><i class="bi bi-shop me-2"></i>Info Toko</div>
                <div class="card-body p-4">
                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf @method('PUT')

                        <div class="mb-3">
                            <label for="store_name" class="form-label fw-medium">Nama Toko</label>
                            <input type="text" name="store_name" id="store_name" class="form-control"
                                   value="{{ $settings['store_name'] }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="store_address" class="form-label fw-medium">Alamat Toko</label>
                            <input type="text" name="store_address" id="store_address" class="form-control"
                                   value="{{ $settings['store_address'] }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="store_phone" class="form-label fw-medium">Telepon / WhatsApp</label>
                            <input type="text" name="store_phone" id="store_phone" class="form-control"
                                   value="{{ $settings['store_phone'] }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Ukuran Kertas Struk</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paper_size" id="paper58" value="58"
                                           {{ $settings['paper_size'] == '58' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="paper58">58mm</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paper_size" id="paper80" value="80"
                                           {{ $settings['paper_size'] == '80' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="paper80">80mm</label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-1"></i> Simpan Pengaturan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- RIGHT: Categories & Units Management --}}
        <div class="col-lg-6">
            {{-- Categories --}}
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-tags me-2"></i>Kategori Produk</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary" id="catCount">{{ $categories->count() }}</span>
                </div>
                <div class="card-body p-3">
                    {{-- Add Category --}}
                    <div class="input-group mb-3" id="categoryAddGroup">
                        <input type="text" class="form-control" id="newCategoryName" placeholder="Nama kategori baru..." maxlength="100">
                        <button class="btn btn-primary" type="button" id="btnAddCategory">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    {{-- Category List --}}
                    <div id="categoryList" style="max-height:250px;overflow-y:auto;">
                        @foreach($categories as $cat)
                            <div class="d-flex justify-content-between align-items-center py-2 px-2 border-bottom category-item" data-id="{{ $cat->id }}">
                                <span>{{ $cat->name }}</span>
                                <div class="d-flex align-items-center gap-1">
                                    <small class="text-muted">{{ $cat->products_count ?? $cat->products()->count() }} produk</small>
                                    <button class="btn btn-sm btn-outline-danger border-0 btn-delete-cat" data-id="{{ $cat->id }}" data-name="{{ $cat->name }}" style="padding:0 .4rem;">
                                        <i class="bi bi-x-lg" style="font-size:.7rem;"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Units --}}
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-rulers me-2"></i>Satuan Produk</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary" id="unitCount">{{ $units->count() }}</span>
                </div>
                <div class="card-body p-3">
                    <div class="input-group mb-3" id="unitAddGroup">
                        <input type="text" class="form-control" id="newUnitName" placeholder="Nama satuan baru..." maxlength="100">
                        <button class="btn btn-primary" type="button" id="btnAddUnit">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    <div id="unitList" style="max-height:250px;overflow-y:auto;">
                        @foreach($units as $u)
                            <div class="d-flex justify-content-between align-items-center py-2 px-2 border-bottom unit-item" data-id="{{ $u->id }}">
                                <span>{{ $u->name }}</span>
                                <div class="d-flex align-items-center gap-1">
                                    <small class="text-muted">{{ $u->products_count ?? $u->products()->count() }} produk</small>
                                    <button class="btn btn-sm btn-outline-danger border-0 btn-delete-unit" data-id="{{ $u->id }}" data-name="{{ $u->name }}" style="padding:0 .4rem;">
                                        <i class="bi bi-x-lg" style="font-size:.7rem;"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
<script>
    const csrfToken = '{{ csrf_token() }}';

    // ─── ADD CATEGORY ───────
    document.getElementById('btnAddCategory').addEventListener('click', addCategory);
    document.getElementById('newCategoryName').addEventListener('keypress', e => { if(e.key==='Enter') addCategory(); });

    function addCategory() {
        const input = document.getElementById('newCategoryName');
        const name = input.value.trim();
        if (!name) return;

        fetch('{{ route("settings.categories.store") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ name })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const list = document.getElementById('categoryList');
                const el = document.createElement('div');
                el.className = 'd-flex justify-content-between align-items-center py-2 px-2 border-bottom category-item';
                el.dataset.id = data.category.id;
                el.innerHTML = `<span>${data.category.name}</span>
                    <div class="d-flex align-items-center gap-1">
                        <small class="text-muted">0 produk</small>
                        <button class="btn btn-sm btn-outline-danger border-0 btn-delete-cat" data-id="${data.category.id}" data-name="${data.category.name}" style="padding:0 .4rem;">
                            <i class="bi bi-x-lg" style="font-size:.7rem;"></i>
                        </button>
                    </div>`;
                list.appendChild(el);
                el.querySelector('.btn-delete-cat').addEventListener('click', handleDeleteCategory);
                input.value = '';
                updateCount('catCount', 1);
                Swal.fire({icon:'success',title:'Berhasil',text:'Kategori ditambahkan!',timer:1500,showConfirmButton:false});
            }
        })
        .catch(() => Swal.fire({icon:'error',title:'Gagal',text:'Kategori sudah ada atau terjadi kesalahan.',timer:2000,showConfirmButton:false}));
    }

    // ─── DELETE CATEGORY ───────
    document.querySelectorAll('.btn-delete-cat').forEach(btn => btn.addEventListener('click', handleDeleteCategory));

    function handleDeleteCategory() {
        const id = this.dataset.id;
        const name = this.dataset.name;
        Swal.fire({
            title: 'Hapus kategori?', text: name, icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#ef4444', confirmButtonText: 'Hapus'
        }).then(r => {
            if (r.isConfirmed) {
                fetch(`/settings/categories/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        document.querySelector(`.category-item[data-id="${id}"]`).remove();
                        updateCount('catCount', -1);
                        Swal.fire({icon:'success',title:'Dihapus!',timer:1500,showConfirmButton:false});
                    } else {
                        Swal.fire({icon:'error',title:'Gagal',text:data.message,timer:2000,showConfirmButton:false});
                    }
                });
            }
        });
    }

    // ─── ADD UNIT ───────
    document.getElementById('btnAddUnit').addEventListener('click', addUnit);
    document.getElementById('newUnitName').addEventListener('keypress', e => { if(e.key==='Enter') addUnit(); });

    function addUnit() {
        const input = document.getElementById('newUnitName');
        const name = input.value.trim();
        if (!name) return;

        fetch('{{ route("settings.units.store") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ name })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const list = document.getElementById('unitList');
                const el = document.createElement('div');
                el.className = 'd-flex justify-content-between align-items-center py-2 px-2 border-bottom unit-item';
                el.dataset.id = data.unit.id;
                el.innerHTML = `<span>${data.unit.name}</span>
                    <div class="d-flex align-items-center gap-1">
                        <small class="text-muted">0 produk</small>
                        <button class="btn btn-sm btn-outline-danger border-0 btn-delete-unit" data-id="${data.unit.id}" data-name="${data.unit.name}" style="padding:0 .4rem;">
                            <i class="bi bi-x-lg" style="font-size:.7rem;"></i>
                        </button>
                    </div>`;
                list.appendChild(el);
                el.querySelector('.btn-delete-unit').addEventListener('click', handleDeleteUnit);
                input.value = '';
                updateCount('unitCount', 1);
                Swal.fire({icon:'success',title:'Berhasil',text:'Satuan ditambahkan!',timer:1500,showConfirmButton:false});
            }
        })
        .catch(() => Swal.fire({icon:'error',title:'Gagal',text:'Satuan sudah ada atau terjadi kesalahan.',timer:2000,showConfirmButton:false}));
    }

    // ─── DELETE UNIT ───────
    document.querySelectorAll('.btn-delete-unit').forEach(btn => btn.addEventListener('click', handleDeleteUnit));

    function handleDeleteUnit() {
        const id = this.dataset.id;
        const name = this.dataset.name;
        Swal.fire({
            title: 'Hapus satuan?', text: name, icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#ef4444', confirmButtonText: 'Hapus'
        }).then(r => {
            if (r.isConfirmed) {
                fetch(`/settings/units/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        document.querySelector(`.unit-item[data-id="${id}"]`).remove();
                        updateCount('unitCount', -1);
                        Swal.fire({icon:'success',title:'Dihapus!',timer:1500,showConfirmButton:false});
                    } else {
                        Swal.fire({icon:'error',title:'Gagal',text:data.message,timer:2000,showConfirmButton:false});
                    }
                });
            }
        });
    }

    function updateCount(id, delta) {
        const el = document.getElementById(id);
        el.textContent = parseInt(el.textContent) + delta;
    }
</script>
@endpush
