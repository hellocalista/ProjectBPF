@extends('partials.app')

@section('title', 'Dashboard Pabrik - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="mb-4">
        <h2 class="mb-1">Dashboard Pabrik</h2>
        <p class="text-secondary mb-0">Ringkasan produk dan pesanan stok dari Penjual.</p>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Jumlah Produk</div><div class="fs-2 fw-bold">{{ number_format($totalProduk) }}</div><a href="{{ route('pabrik.produk.index') }}" class="small">Kelola produk</a></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Pesanan Penjual</div><div class="fs-2 fw-bold">{{ number_format($totalPesanan) }}</div><a href="{{ route('pabrik.pesanan.index') }}" class="small">Lihat pesanan</a></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Menunggu Diproses</div><div class="fs-2 fw-bold">{{ number_format($pesananMenunggu) }}</div></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Total Stok Variasi</div><div class="fs-2 fw-bold">{{ number_format($totalStok) }}</div><div class="small text-secondary">pcs tersedia di Pabrik</div></div></div></div>
    </div>
    <div class="card card-lg">
        <div class="card-header border-bottom-0 d-flex justify-content-between align-items-center"><h5 class="mb-0">Pesanan Terbaru</h5><a href="{{ route('pabrik.pesanan.index') }}" class="btn btn-outline-primary btn-sm">Semua Pesanan</a></div>
        <div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Kode</th><th>Penjual</th><th>Item</th><th>Status</th><th>Tanggal</th><th></th></tr></thead><tbody>
            @forelse($pesananTerbaru as $order)
                <tr><td>{{ $order->pesanan_id }}</td><td>{{ $order->penjual->user->name ?? $order->penjual->nama_toko ?? '-' }}</td><td>{{ $order->items->sum('jumlah') }} pcs</td><td><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></td><td>{{ $order->created_at->format('d-m-Y') }}</td><td><a class="btn btn-sm btn-outline-dark" href="{{ route('pabrik.pesanan.edit', $order->pesanan_id) }}">Detail</a></td></tr>
            @empty
                <tr><td colspan="6" class="text-center py-4">Belum ada pesanan dari Penjual.</td></tr>
            @endforelse
        </tbody></table></div>
    </div>
</div>
@endsection
