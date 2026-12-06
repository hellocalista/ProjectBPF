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
                            <h5 class="mb-0">Data Penjual</h5>
                        </div>
                    </div>
                    <!-- table -->
                    <div class="table-responsive">
                        <table class="table text-nowrap mb-0 table-centered table-hover">
                            <thead>
                                <tr>
                                    <th>Toko</th>
                                    {{-- <th>Penjual</th> --}}
                                    <th>No HP</th>
                                    {{-- <th>Alamat</th> --}}
                                    <th>Domisili</th>
                                    <th>Bergabung</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataPenjual as $item)
                                <tr>
                                    <td>{{$item->nama_toko}}</td>
                                    {{-- <td>{{$item->nama_penjual}}</td> --}}
                                    <td>{{$item->noHp}}</td>
                                    {{-- <td>{{$item->alamat}}</td> --}}
                                    <td>{{$item->domisili}}</td>
                                    <td>{{$item->tanggal_bergabung}}</td>
                                </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
