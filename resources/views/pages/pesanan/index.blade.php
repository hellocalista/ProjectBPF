@extends('partials.app')

@section('title', 'Pesanan Penjual - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="mb-4"><h2 class="mb-1">Pesanan dari Penjual</h2><p class="text-secondary mb-0">Periksa rincian variasi dan perbarui status pesanan.</p></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card card-lg"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Kode Pesanan</th><th>Penjual</th><th>Jumlah Item</th><th>Total</th><th>Status</th><th>Tanggal</th><th></th></tr></thead><tbody>
        @forelse($dataPesanan as $order)
            <tr><td>{{ $order->pesanan_id }}</td><td>{{ $order->penjual->user->name ?? $order->penjual->nama_toko ?? '-' }}</td><td>{{ $order->items->sum('jumlah') }} pcs</td><td>Rp {{ number_format($order->items->sum(fn($item) => $item->harga_modal_saat_transaksi * $item->jumlah), 0, ',', '.') }}</td><td><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></td><td>{{ $order->created_at->format('d-m-Y') }}</td><td><a href="{{ route('pabrik.pesanan.edit', $order->pesanan_id) }}" class="btn btn-sm btn-outline-primary">Detail / Proses</a></td></tr>
        @empty
            <tr><td colspan="7" class="text-center py-4">Belum ada pesanan stok dari Penjual.</td></tr>
        @endforelse
    </tbody></table></div></div>
</div>
@endsection
