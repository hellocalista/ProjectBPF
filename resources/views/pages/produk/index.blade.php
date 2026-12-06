@extends('partials.app')

@section('title', 'Produk Pabrik - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div><h2 class="mb-1">Produk Pabrik</h2><p class="text-secondary mb-0">Kelola produk dan stok setiap kombinasi warna dan ukuran.</p></div>
        <a href="{{ route('pabrik.produk.create') }}" class="btn btn-primary">Tambah Produk</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card card-lg"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Produk</th><th>Jenis Bahan</th><th>Variasi</th><th>Stok</th><th>Harga ke Penjual</th><th>Aksi</th></tr></thead><tbody>
        @forelse($dataProduk as $produk)
            <tr>
                <td><div class="d-flex align-items-center gap-3">@if($produk->gambar)<img src="{{ asset('storage/' . $produk->gambar) }}" width="56" height="56" class="rounded" style="object-fit:cover">@else<img src="{{ asset('assets/images/ecommerce/product-1.jpg') }}" width="56" height="56" class="rounded" style="object-fit:cover">@endif<div><strong>{{ $produk->nama }}</strong><div class="small text-secondary">{{ $produk->deskripsi }}</div></div></div></td>
                <td>{{ $produk->jenis_bahan }}</td>
                <td>@foreach($produk->variasi as $variant)<span class="badge bg-light text-dark border me-1 mb-1">{{ $variant->warna }} / {{ $variant->ukuran }}</span>@endforeach</td>
                <td>{{ $produk->variasi->sum('stok') }} pcs</td>
                <td>Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</td>
                <td class="text-nowrap"><a href="{{ route('pabrik.produk.edit', $produk) }}" class="btn btn-sm btn-outline-primary">Edit</a><form action="{{ route('pabrik.produk.destroy', $produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-4">Belum ada produk.</td></tr>
        @endforelse
    </tbody></table></div></div>
</div>
@endsection
