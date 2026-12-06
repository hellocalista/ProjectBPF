@extends('partials.app')

@section('title', 'Detail Pesanan - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="mb-4"><a href="{{ route('pabrik.pesanan.index') }}" class="text-decoration-none">← Kembali</a><h2 class="mt-2 mb-1">{{ $dataPesanan->pesanan_id }}</h2><p class="text-secondary mb-0">Pesanan stok dari {{ $dataPesanan->penjual->user->name ?? $dataPesanan->penjual->nama_toko ?? '-' }}</p></div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card card-lg mb-4"><div class="card-header"><h5 class="mb-0">Rincian Produk</h5></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Produk</th><th>Warna</th><th>Ukuran</th><th>Jumlah</th><th>Harga per Pcs</th><th>Subtotal</th></tr></thead><tbody>
        @foreach($dataPesanan->items as $item)
            <tr><td>{{ $item->produk->nama ?? '-' }}</td><td>{{ $item->warna_saat_transaksi ?? $item->variasi->warna ?? '-' }}</td><td>{{ $item->ukuran_saat_transaksi ?? $item->variasi->ukuran ?? '-' }}</td><td>{{ $item->jumlah }}</td><td>Rp {{ number_format($item->harga_modal_saat_transaksi, 0, ',', '.') }}</td><td>Rp {{ number_format($item->harga_modal_saat_transaksi * $item->jumlah, 0, ',', '.') }}</td></tr>
        @endforeach
    </tbody></table></div></div>
    <div class="card card-lg"><div class="card-body"><form action="{{ route('pabrik.pesanan.update', $dataPesanan->pesanan_id) }}" method="POST">@csrf @method('PUT')
        <div class="row g-3 align-items-end"><div class="col-md-6"><label class="form-label">Status Pesanan</label><select name="status" class="form-select" @disabled($dataPesanan->status === 'selesai')><option value="pending" @selected($dataPesanan->status === 'pending')>Menunggu</option><option value="diproses" @selected($dataPesanan->status === 'diproses')>Diproses</option><option value="dikirim" @selected($dataPesanan->status === 'dikirim')>Dikirim</option><option value="selesai" @selected($dataPesanan->status === 'selesai')>Selesai / Diterima Penjual</option></select><small class="text-secondary">Stok Penjual bertambah ketika status diubah menjadi Selesai.</small></div><div class="col-md-6"><button class="btn btn-primary" @disabled($dataPesanan->status === 'selesai')>Simpan Status</button></div></div>
    </form></div></div>
</div>
@endsection
