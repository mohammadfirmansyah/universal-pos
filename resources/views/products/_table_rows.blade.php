@forelse($products as $product)
    <tr>
        <td class="ps-3"><code class="text-muted">{{ $product->barcode ?? '-' }}</code></td>
        <td class="fw-semibold text-break-cell">{{ $product->name }}</td>
        <td><span class="badge bg-secondary bg-opacity-10 text-dark">{{ $product->category->name ?? '-' }}</span></td>
        <td class="text-center">
            @if($product->stock == 0)
                <span class="badge badge-low">Habis</span>
            @elseif($product->stock < 10)
                <span class="badge badge-warn">{{ $product->stock }}</span>
            @else
                <span class="badge badge-ok">{{ $product->stock }}</span>
            @endif
        </td>
        <td>{{ $product->unit->name ?? '-' }}</td>
        <td class="text-end">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
        <td class="text-end">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
        <td class="text-center pe-3">
            <div class="dropstart">
                <button class="btn btn-sm btn-light border-0" type="button" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <ul class="dropdown-menu shadow border-0">
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('products.edit', $product) }}">
                            <i class="bi bi-pencil-square me-2 text-warning"></i>Edit
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                              onsubmit="event.preventDefault(); Swal.fire({title:'Hapus produk ini?',text:'{{ addslashes($product->name) }}',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',confirmButtonText:'Ya, Hapus!'}).then(r=>{if(r.isConfirmed)this.submit()})">
                            @csrf @method('DELETE')
                            <button type="submit" class="dropdown-item py-2 text-danger">
                                <i class="bi bi-trash me-2"></i>Hapus
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center text-muted py-5">
            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
            @if(!empty($search))
                Tidak ada produk yang cocok dengan "{{ $search }}".
            @else
                Belum ada produk. <a href="{{ route('products.create') }}">Tambah sekarang</a>
            @endif
        </td>
    </tr>
@endforelse
