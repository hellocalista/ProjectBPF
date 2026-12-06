@extends('partials.app')

@section('title', 'Detail Pembelian Stok - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="mb-4"><a href="{{ route('penjual.pembelian.riwayat') }}" class="text-decoration-none">← Kembali ke riwayat</a><h2 class="mt-2 mb-1">{{ $order->pesanan_id }}</h2><p class="text-secondary mb-0">Dibuat {{ $order->created_at->format('d-m-Y H:i') }}</p></div>
    <div class="card card-lg mb-4"><div class="card-body"><div class="row g-3"><div class="col-md-4"><div class="small text-secondary">Status</div><strong>{{ ucfirst($order->status) }}</strong></div><div class="col-md-4"><div class="small text-secondary">Jenis Pesanan</div><strong>{{ $order->jenis_pesanan === 'ambil_stok' ? 'Pembelian Stok' : 'Permintaan Produksi' }}</strong></div><div class="col-md-4"><div class="small text-secondary">Catatan</div><strong>{{ $order->catatan ?: '-' }}</strong></div></div></div></div>
    <div class="card card-lg"><div class="card-header"><h5 class="mb-0">Rincian Produk</h5></div><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Produk</th><th>Warna</th><th>Ukuran</th><th>Jumlah</th><th>Harga Beli / pcs</th><th>Subtotal</th></tr></thead><tbody>
        @foreach($order->items as $item)
            <tr><td>{{ $item->produk->nama ?? '-' }}</td><td>{{ $item->warna_saat_transaksi ?? $item->variasi->warna ?? '-' }}</td><td>{{ $item->ukuran_saat_transaksi ?? $item->variasi->ukuran ?? '-' }}</td><td>{{ $item->jumlah }}</td><td>Rp {{ number_format($item->harga_modal_saat_transaksi, 0, ',', '.') }}</td><td>Rp {{ number_format($item->harga_modal_saat_transaksi * $item->jumlah, 0, ',', '.') }}</td></tr>
        @endforeach
    </tbody><tfoot><tr><th colspan="5" class="text-end">Total Pembelian</th><th>Rp {{ number_format($order->items->sum(fn($item) => $item->harga_modal_saat_transaksi * $item->jumlah), 0, ',', '.') }}</th></tr></tfoot></table></div></div>
    <div class="alert alert-light border mt-4">Stok toko bertambah setelah Pabrik mengubah status pesanan menjadi Selesai.</div>
</div>
@endsection
