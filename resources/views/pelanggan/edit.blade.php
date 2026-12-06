@extends('layouts.AppDashboard')

@section('title', 'Edit Profil - JOYMAKER KAOS POLOS')

@section('content')
<section class="container padding-large joymaker-customer-page customer-profile">

    <div class="profile-navigation">
        <a href="{{ route('pelanggan.profile') }}"
           class="back-button"
           aria-label="Kembali ke Profil"
           title="Kembali ke Profil">
            <iconify-icon icon="mdi:home-outline"></iconify-icon>
        </a>
    </div>

    <div class="customer-profile-heading">
        <span>AKUN PELANGGAN</span>
        <h1>Edit Profil</h1>
        <p>Perbarui informasi pribadi dan alamat pengiriman kamu.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('pelanggan.profile.update') }}"
          class="customer-edit-form">

        @csrf
        @method('PUT')

        <div class="customer-info-card">

            <h5>Informasi Pribadi</h5>

            <div class="mb-3">
                <label class="form-label" for="name">Nama Lengkap</label>
                <input
                    type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Alamat Email</label>
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label" for="phone">Nomor Handphone</label>
                <input
                    type="text"
                    class="form-control"
                    id="phone"
                    name="phone"
                    value="{{ old('phone', $user->phone) }}"
                    placeholder="08xxxxxxxxxx"
                >
            </div>

            <div class="customer-info-divider"></div>

            <h5>Alamat Pengiriman</h5>

            <div class="mb-3">
                <label class="form-label" for="address">Alamat Lengkap</label>
                <textarea
                    class="form-control"
                    id="address"
                    name="address"
                    rows="3"
                    placeholder="Nama jalan, nomor rumah, RT/RW"
                >{{ old('address', $user->address) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="district">Kecamatan</label>
                    <input
                        type="text"
                        class="form-control"
                        id="district"
                        name="district"
                        value="{{ old('district', $user->district) }}"
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="city">Kota / Kabupaten</label>
                    <input
                        type="text"
                        class="form-control"
                        id="city"
                        name="city"
                        value="{{ old('city', $user->city) }}"
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="province">Provinsi</label>
                    <input
                        type="text"
                        class="form-control"
                        id="province"
                        name="province"
                        value="{{ old('province', $user->province) }}"
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="postal_code">Kode Pos</label>
                    <input
                        type="text"
                        class="form-control"
                        id="postal_code"
                        name="postal_code"
                        value="{{ old('postal_code', $user->postal_code) }}"
                    >
                </div>
            </div>

            <div class="customer-info-divider"></div>

            <h5>Ubah Password</h5>

            <p class="text-muted small">
                Kosongkan bagian ini jika tidak ingin mengubah password.
            </p>

            <div class="mb-3">
                <label class="form-label" for="password">Password Baru</label>
                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    placeholder="Masukkan password baru"
                    autocomplete="new-password"
                >
            </div>

            <div class="mb-3">
                <label class="form-label" for="password_confirmation">
                    Konfirmasi Password
                </label>
                <input
                    type="password"
                    class="form-control"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password baru"
                    autocomplete="new-password"
                >
            </div>

            <div class="customer-card-footer">
                <a href="{{ route('pelanggan.profile') }}" class="customer-cancel-button">
                    Batal
                </a>

                <button type="submit" class="customer-save-button">
                    <iconify-icon icon="solar:diskette-linear" width="18"></iconify-icon>
                    Simpan Perubahan
                </button>
            </div>

        </div>
    </form>
</section>
@endsection