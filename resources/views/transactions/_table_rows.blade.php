@forelse($transactions as $trx)
    <tr>
        <td class="ps-3">
            <code class="text-primary fw-bold">{{ $trx->invoice_number }}</code>
        </td>
        <td>{{ \Carbon\Carbon::parse($trx->transaction_date)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} <small class="text-muted">WIB</small></td>
        <td class="text-center">
            <span class="badge bg-secondary bg-opacity-10 text-dark">{{ $trx->transactionDetails->count() }} item</span>
        </td>
        <td class="text-end fw-bold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
        <td class="text-center pe-3">
            <div class="dropstart">
                <button class="btn btn-sm btn-light border-0" type="button" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <ul class="dropdown-menu shadow border-0">
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('transactions.show', $trx) }}">
                            <i class="bi bi-receipt me-2 text-primary"></i>Detail & Cetak
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('transactions.destroy', $trx) }}" method="POST"
                              onsubmit="event.preventDefault(); Swal.fire({title:'Hapus transaksi ini?',text:'{{ $trx->invoice_number }}',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',confirmButtonText:'Ya, Hapus!'}).then(r=>{if(r.isConfirmed)this.submit()})">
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
        <td colspan="5" class="text-center text-muted py-5">
            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
            @if(!empty($search))
                Tidak ada transaksi yang cocok dengan "{{ $search }}".
            @else
                Belum ada transaksi. <a href="{{ route('transactions.create') }}">Buat sekarang</a>
            @endif
        </td>
    </tr>
@endforelse
