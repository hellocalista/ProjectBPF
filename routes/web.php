<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PesananItemController;

Route::get('/', function () {
    return view('pages.dashboard');
})->name('dashboard');

Route::resource('produk', ProdukController::class);

Route::resource('penjual', PenjualController::class);

Route::resource('pesanan', PesananController::class);

Route::resource('pesananItem', PesananItemController::class);
