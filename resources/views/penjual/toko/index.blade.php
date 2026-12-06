@extends('partials.app')

@section('title', 'Produk Toko - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="mb-4"><h2 class="mb-1">Produk Toko Saya</h2><p class="text-secondary mb-0">Atur harga jual dan status tampil produk untuk Pelanggan.</p></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card card-lg"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Produk</th><th>Variasi / Stok</th><th>Harga Modal Terakhir</th><th>Atur Produk Toko</th><th>Status</th></tr></thead><tbody>
        @forelse($products as $listing)
            @php $ownedStocks = $listing->produk->variasi->map(fn($variant) => ['variant' => $variant, 'stock' => $variant->stokPenjual->firstWhere('penjual_user_id', auth()->id())])->filter(fn($row) => $row['stock'] && $row['stock']->stok > 0); @endphp
            @php $storeImage = $listing->gambar ?: $listing->produk->gambar; @endphp
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $storeImage ? asset('storage/' . $storeImage) : asset('images/kaos-polos-placeholder.svg') }}" alt="{{ $listing->produk->nama }}" width="64" height="76" class="rounded" style="object-fit:cover">
                        <div><strong>{{ $listing->produk->nama }}</strong><div class="small text-secondary">{{ $listing->produk->jenis_bahan }}</div></div>
                    </div>
                </td>
                <td>@forelse($ownedStocks as $row)<div class="small">{{ $row['variant']->warna }} / {{ $row['variant']->ukuran }}: {{ $row['stock']->stok }} pcs</div>@empty<span class="text-secondary small">Stok belum diterima</span>@endforelse</td>
                <td>Rp {{ number_format($ownedStocks->first()['stock']->harga_modal ?? 0, 0, ',', '.') }}</td>
                <td>
                    <form action="{{ route('penjual.toko.update', $listing) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-2" style="min-width:230px">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="harga_jual" min="1" value="{{ $listing->harga_jual }}" class="form-control form-control-sm" placeholder="Harga jual">
                        <select name="aktif" class="form-select form-select-sm">
                            <option value="1" @selected($listing->aktif)>Tampil</option>
                            <option value="0" @selected(!$listing->aktif)>Sembunyikan</option>
                        </select>
                        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control form-control-sm">
                        <small class="text-secondary">Kosongkan jika tetap memakai gambar Pabrik. Maksimal 2 MB.</small>
                        <button class="btn btn-sm btn-outline-primary">Simpan Perubahan</button>
                    </form>
                </td>
                <td><span class="badge {{ $listing->aktif ? 'bg-success' : 'bg-secondary' }}">{{ $listing->aktif ? 'Tampil' : 'Disembunyikan' }}</span></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center py-4">Belum ada produk. Pesan stok terlebih dahulu dari katalog Pabrik.</td></tr>
        @endforelse
    </tbody></table></div></div>
</div>
@endsection
