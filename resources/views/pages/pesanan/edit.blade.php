@extends('partials.app')

@section('content')
    <div class="custom-container">
        <!-- row -->
        <div class="row g-6 mb-6">
            <div class="col-xl-12">
                <!-- card -->
                <div class="card card-lg">
                    <!-- card header -->
                    <div class="card-header border-bottom-0">
                        <div>
                            <h5 class="mb-0">Edit Pesanan</h5>
                        </div>
                    </div>
                    <form action="{{ route('pesanan.update', $dataPesanan->pesanan_id)}}" method="POST">
                        @csrf @method('PUT')
                        <div class="row mb-4">
                            <div class="col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label for="pesanan_id" class="form-label">Kode Pesanan</label>
                                    <input type="text" id="pesanan_id" class="form-control" name="pesanan_id" value="{{$dataPesanan->pesanan_id}}" readonly>
                                </div>

                                <div class="mb-3">
                                    <label for="penjual_id" class="form-label">Kategori</label>
                                    <input type="text" id="penjual_id" class="form-control" name="penjual_id" value="{{$dataPesanan->penjual_id}}" readonly>
                                </div>

                                <div class="mb-3">
                                    <label for="jenis_pesanan" class="form-label">Jenis Pesanan</label>
                                    <input type="text" id="jenis_pesanan" class="form-control" name="jenis_pesanan" value="{{$dataPesanan->jenis_pesanan}}" readonly>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select id="status" name="status" class="form-select">
                                        <option selected>-- Pilih --</option>
                                        <option value="pending" {{$dataPesanan->ukuran == 'Pending' ? 'selected' : ''}}>Pending</option>
                                        <option value="diproses" {{$dataPesanan->ukuran == 'Proses' ? 'selected' : ''}}>Proses</option>
                                        <option value="dikirim" {{$dataPesanan->ukuran == 'Kirim' ? 'selected' : ''}}>Kirim</option>
                                        <option value="selesai" {{$dataPesanan->ukuran == 'Selesai' ? 'selected' : ''}}>Selesai</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="stok" class="form-label">Catatan</label>
                                    <input type="text" id="catatan" class="form-control" name="catatan" value="{{$dataPesanan->catatan}}" readonly>
                                </div>


                            </div>

                            <div class="col-lg-4 col-sm-12">
                                <div class="">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="{{ route('pesanan.index') }}"
                                        class="btn btn-outline-secondary ms-2">Batal</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
