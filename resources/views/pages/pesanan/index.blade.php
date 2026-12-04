@extends('partials.app')

@section('content')
    <div class="custom-container">
        <!-- row -->
        <div class="row g-6 mb-6">
            <div class="col-xl-12">
                <!-- card -->
                <div class="card card-lg">
                    <!-- card header -->
                    <div class="card-header border-bottom-0">
                        <div>
                            <h5 class="mb-0">Data Pesanan</h5>
                        </div>
                    </div>
                    <!-- table -->
                    <div class="table-responsive">
                        <table class="table text-nowrap mb-0 table-centered table-hover">
                            <thead>
                                <tr>
                                    <th>Kode Pesanan</th>
                                    <th>Penjual</th>
                                    <th>Jenis Pesanan</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataPesanan as $item)
                                    <tr>
                                        <td>{{ $item->pesanan_id }}</td>
                                        <td>{{ $item->penjual_id }}</td>
                                        <td>{{ $item->jenis_pesanan }}</td>
                                        <td>{{ $item->status }}</td>
                                        <td>{{ $item->catatan }}</td>
                                        <td>
                                            <a href="{{ route('pesanan.edit', $item->pesanan_id) }}"
                                                class="btn btn-info btn-sm">
                                                <svg class="icon icon-xs me-2" data-slot="icon" fill="none"
                                                    stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24"
                                                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10">
                                                    </path>
                                                </svg>
                                                Edit
                                            </a>
                                            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalDetail-{{ $item->pesanan_id }}">
                                                <svg class="icon icon-xs me-2" data-slot="icon" fill="none"
                                                    stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24"
                                                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                </svg>
                                                Lihat
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @foreach ($dataPesanan as $item)
                            <div class="modal fade" id="modalDetail-{{ $item->pesanan_id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Rincian Item: {{ $item->pesanan_id }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-bordered table-sm">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Produk</th>
                                                        <th>Jumlah</th>
                                                        <th>Harga Jual</th>
                                                        <th>Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $total = 0; @endphp
                                                    @forelse ($item->items as $detail)
                                                        @php
                                                            $subtotal =
                                                                $detail->jumlah * $detail->harga_jual_saat_transaksi;
                                                            $total += $subtotal;
                                                        @endphp
                                                        <tr>
                                                            <td>{{ $detail->produk->nama ?? '-' }}</td>
                                                            <td>{{ $detail->jumlah }} pcs</td>
                                                            <td>Rp
                                                                {{ number_format($detail->harga_jual_saat_transaksi, 0, ',', '.') }}
                                                            </td>
                                                            <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="4" class="text-center">Tidak ada item pesanan.
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                                <tfoot>
                                                    <tr class="table-light">
                                                        <th colspan="3" class="text-end">Total:</th>
                                                        <th>Rp {{ number_format($total, 0, ',', '.') }}</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
