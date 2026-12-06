@extends('layouts.AppDashboard')

@section('title', 'Profil Saya - JOYMAKER KAOS POLOS')

@section('content')
<section class="container padding-large joymaker-customer-page customer-profile">

    <div class="profile-navigation">
        <a href="{{ route('home') }}"
           class="back-button"
           aria-label="Kembali ke Home"
           title="Kembali ke Home">
            <iconify-icon icon="mdi:home-outline"></iconify-icon>
        </a>
    </div>

    <div class="customer-profile-heading">
        <span>AKUN PELANGGAN</span>
        <h1>Profil Saya</h1>
        <p>Informasi pribadi dan alamat pengiriman kamu.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="customer-info-card">

        <div class="customer-info-top">
            <div class="customer-avatar">
                <iconify-icon icon="healthicons:person" width="38"></iconify-icon>
            </div>
            <div>
                <h3>{{ $user->name }}</h3>
                <span>Pelanggan JOYMAKER KAOS POLOS</span>
            </div>
        </div>

        <div class="customer-info-divider"></div>

        <h5>Informasi Pribadi</h5>

        <div class="customer-info-grid">
            <div class="customer-info-item">
                <span>Alamat Email</span>
                <p>{{ $user->email ?: '-' }}</p>
            </div>

            <div class="customer-info-item">
                <span>Nomor Handphone</span>
                <p>{{ $user->phone ?: 'Belum diisi' }}</p>
            </div>
        </div>

        <div class="customer-info-divider"></div>

        <h5>Alamat Pengiriman</h5>

        <div class="customer-info-item customer-address">
            <span>Alamat Lengkap</span>
            <p>{{ $user->address ?: 'Belum diisi' }}</p>
        </div>

        <div class="customer-info-grid">
            <div class="customer-info-item">
                <span>Kecamatan</span>
                <p>{{ $user->district ?: 'Belum diisi' }}</p>
            </div>

            <div class="customer-info-item">
                <span>Kota / Kabupaten</span>
                <p>{{ $user->city ?: 'Belum diisi' }}</p>
            </div>

            <div class="customer-info-item">
                <span>Provinsi</span>
                <p>{{ $user->province ?: 'Belum diisi' }}</p>
            </div>

            <div class="customer-info-item">
                <span>Kode Pos</span>
                <p>{{ $user->postal_code ?: 'Belum diisi' }}</p>
            </div>
        </div>

        <div class="customer-card-footer">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="customer-logout-button">
                    <iconify-icon icon="solar:logout-2-linear" width="19"></iconify-icon>
                    Logout
                </button>
            </form>

            <a href="{{ route('pelanggan.profile.edit') }}" class="customer-edit-button">
                <iconify-icon icon="solar:pen-new-square-linear" width="19"></iconify-icon>
                Edit Profil
            </a>

        </div>

    </div>
</section>
@endsection