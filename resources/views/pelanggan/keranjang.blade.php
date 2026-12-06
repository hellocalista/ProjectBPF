@extends('layouts.AppDashboard')

@section('title', 'Keranjang - Joymaker')

@section('content')
@include('pelanggan._navbar')
<section class="container py-5 joymaker-customer-page customer-cart">
    <div class="customer-page-heading"><span class="eyebrow">JOYMAKER STORE</span><h1>Keranjang Belanja</h1><p>Periksa kembali variasi dan jumlah produk sebelum melanjutkan pembayaran.</p></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($removedItems)<div class="alert alert-warning">Produk yang sudah tidak tersedia telah dihapus dari keranjang.</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @if(count($items))
        <div class="table-responsive customer-cart-table">
            <table class="table align-middle mb-0">
                <thead><tr><th>Produk</th><th>Warna / Ukuran</th><th>Harga</th><th style="width:150px">Jumlah</th><th>Subtotal</th><th></th></tr></thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td><div class="d-flex align-items-center gap-3"><img src="{{ ($item['listing']->gambar ?: $item['listing']->produk->gambar) ? asset('storage/' . ($item['listing']->gambar ?: $item['listing']->produk->gambar)) : asset('images/kaos-polos-placeholder.svg') }}" class="rounded cart-product-image"><div><strong class="cart-product-name">{{ $item['listing']->produk->nama }}</strong><div class="small text-secondary">Toko: {{ $item['listing']->penjual->name ?? 'Penjual' }}</div></div></div></td>
                            <td>{{ $item['variation']->warna }} / {{ $item['variation']->ukuran }}</td>
                            <td>Rp {{ number_format($item['listing']->harga_jual, 0, ',', '.') }}</td>
                            <td>
                                <div class="quantity-control">
                                    <form action="{{ route('pelanggan.keranjang.update', [$item['listing']->id, $item['variation']->id]) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="jumlah" value="{{ max(1, $item['jumlah'] - 1) }}">
                                        <button type="submit" class="btn btn-outline-dark btn-sm" aria-label="Kurangi jumlah" {{ $item['jumlah'] <= 1 ? 'disabled' : '' }}>−</button>
                                    </form>
                                    <span class="fw-semibold">{{ $item['jumlah'] }}</span>
                                    <form action="{{ route('pelanggan.keranjang.update', [$item['listing']->id, $item['variation']->id]) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="jumlah" value="{{ min($item['stock'], $item['jumlah'] + 1) }}">
                                        <button type="submit" class="btn btn-outline-dark btn-sm" aria-label="Tambah jumlah" {{ $item['jumlah'] >= $item['stock'] ? 'disabled' : '' }}>+</button>
                                    </form>
                                </div>
                                <small class="text-secondary-">Stok: {{ $item['stock'] }}</small>
                            </td>
                            <td>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                            <td><form action="{{ route('pelanggan.keranjang.destroy', [$item['listing']->id, $item['variation']->id]) }}" method="POST">@csrf @method('DELETE')<button class="cart-remove-button">Hapus</button></form></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 gap-3">
            <a href="{{ route('pelanggan.katalog') }}" class="btn btn-outline-dark">Lanjut Belanja</a>
            <div class="customer-cart-summary">
                <div class="small text-secondary mb-1">Total Belanja</div>
                <div class="summary-total mb-3">Rp {{ number_format($total, 0, ',', '.') }}</div>
                @if($canCheckout)
                    <a href="{{ route('pelanggan.checkout') }}" class="btn btn-dark px-5">Lanjut ke Pembayaran</a>
                @else
                    <button type="button" class="btn btn-dark px-5" disabled>Lanjut ke Pembayaran</button>
                    <div class="small text-danger mt-2">Sesuaikan jumlah dengan stok yang tersedia.</div>
                @endif
            </div>
        </div>
    @else
        <div class="customer-empty-state"><div class="empty-icon"><iconify-icon icon="mdi:cart-outline"></iconify-icon></div><h5>Keranjang masih kosong</h5><p class="text-secondary">Pilih produk dari katalog untuk mulai berbelanja.</p><a href="{{ route('pelanggan.katalog') }}" class="btn btn-dark">Lihat Katalog</a></div>
    @endif
</section>
@endsection
