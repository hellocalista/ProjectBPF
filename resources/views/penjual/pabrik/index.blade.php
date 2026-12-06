@extends('partials.app')

@section('title', 'Katalog Pabrik - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><h2 class="mb-1">Katalog Produk Pabrik</h2><p class="text-secondary mb-0">Pilih stok untuk dijual kembali di toko Anda.</p></div><a href="{{ route('penjual.pembelian.riwayat') }}" class="btn btn-outline-primary">Riwayat Pembelian</a></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="GET" class="mb-4"><div class="input-group"><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari produk pabrik"><button class="btn btn-dark">Cari</button></div></form>
    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-6 col-xl-4"><div class="card card-lg h-100 overflow-hidden">
                <img src="{{ $product->gambar ? asset('storage/' . $product->gambar) : asset('images/kaos-polos-placeholder.svg') }}" alt="{{ $product->nama }}" style="height:220px;width:100%;object-fit:cover">
                <div class="card-body d-flex flex-column"><div class="small text-secondary">{{ $product->jenis_bahan }}</div><h5 class="mt-1">{{ $product->nama }}</h5><p class="text-secondary small">{{ $product->deskripsi }}</p><div class="small text-secondary">Harga beli dari Pabrik</div><div class="fw-semibold mb-2">Rp {{ number_format($product->harga_jual, 0, ',', '.') }} / pcs</div><div class="small text-secondary mb-3">{{ $product->variasi->count() }} variasi, stok {{ $product->variasi->sum('stok') }} pcs</div><a href="{{ route('penjual.pembelian.create', $product) }}" class="btn btn-primary mt-auto">Pilih Produk</a></div>
            </div></div>
        @empty
            <div class="col-12"><div class="card card-lg"><div class="card-body text-center py-5">Produk Pabrik belum tersedia.</div></div></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</div>
@endsection
