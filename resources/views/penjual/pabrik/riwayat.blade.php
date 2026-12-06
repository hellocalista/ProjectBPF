@extends('partials.app')

@section('title', 'Riwayat Pembelian Stok - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4"><div><h2 class="mb-1">Riwayat Pembelian Stok</h2><p class="text-secondary mb-0">Status pesanan yang diproses oleh Pabrik.</p></div><a href="{{ route('penjual.pembelian.index') }}" class="btn btn-primary">Pesan Stok</a></div>
    <div class="card card-lg"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Kode</th><th>Produk</th><th>Jumlah</th><th>Total Modal</th><th>Status</th><th>Tanggal</th><th></th></tr></thead><tbody>
        @forelse($orders as $order)
            <tr><td>{{ $order->pesanan_id }}</td><td>{{ $order->items->map(fn($item) => $item->produk->nama ?? '-')->unique()->join(', ') }}</td><td>{{ $order->items->sum('jumlah') }} pcs</td><td>Rp {{ number_format($order->items->sum(fn($item) => $item->harga_modal_saat_transaksi * $item->jumlah), 0, ',', '.') }}</td><td><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></td><td>{{ $order->created_at->format('d-m-Y') }}</td><td><a href="{{ route('penjual.pembelian.show', $order->pesanan_id) }}" class="btn btn-sm btn-outline-primary">Detail</a></td></tr>
        @empty
            <tr><td colspan="7" class="text-center py-4">Belum ada pembelian stok.</td></tr>
        @endforelse
    </tbody></table></div><div class="p-3">{{ $orders->links() }}</div></div>
</div>
@endsection
