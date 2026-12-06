@extends('partials.app')

@section('title', 'Pesan Stok Pabrik - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="mb-4"><a href="{{ route('penjual.pembelian.index') }}" class="text-decoration-none">← Kembali ke katalog</a><h2 class="mt-2 mb-1">Pesan Stok Pabrik</h2><p class="text-secondary mb-0">{{ $produk->nama }} · {{ $produk->jenis_bahan }}</p></div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="row g-4">
        <div class="col-lg-5"><div class="card card-lg overflow-hidden"><img src="{{ $produk->gambar ? asset('storage/' . $produk->gambar) : asset('images/kaos-polos-placeholder.svg') }}" style="width:100%;height:280px;object-fit:cover"><div class="card-body"><h4>{{ $produk->nama }}</h4><p class="text-secondary">{{ $produk->deskripsi }}</p><div class="small text-secondary">Harga beli dari Pabrik</div><div class="fs-5 fw-semibold">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }} / pcs</div></div></div></div>
        <div class="col-lg-7"><div class="card card-lg"><div class="card-body"><form action="{{ route('penjual.pembelian.store', $produk) }}" method="POST">@csrf
            <div class="mb-3"><label class="form-label">Variasi Warna dan Ukuran</label><select name="variasi_id" class="form-select" required><option value="">Pilih variasi</option>@foreach($produk->variasi as $variant)<option value="{{ $variant->id }}" @disabled($variant->stok < 1)>{{ $variant->warna }} / {{ $variant->ukuran }} — stok {{ $variant->stok }} pcs</option>@endforeach</select></div>
            <div class="mb-3"><label class="form-label">Jumlah Pembelian</label><input type="number" name="jumlah" min="1" value="1" class="form-control" required></div>
            <div class="mb-4"><label class="form-label">Catatan untuk Pabrik</label><textarea name="catatan" rows="3" class="form-control">{{ old('catatan') }}</textarea></div>
            <div class="alert alert-light border">Stok Pabrik akan dicadangkan saat pesanan dibuat. Stok toko Anda bertambah setelah Pabrik menyelesaikan pesanan.</div>
            <button class="btn btn-primary">Kirim Pesanan</button>
        </form></div></div></div>
    </div>
</div>
@endsection
