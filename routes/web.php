
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login/{role?}', [AuthController::class, 'showLogin'])
        ->whereIn('role', ['pelanggan', 'penjual', 'pabrik', 'admin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/akun', [UserController::class, 'profile'])
        ->name('pelanggan.profile');

    Route::get('/akun/edit', [UserController::class, 'editProfile'])
        ->name('pelanggan.profile.edit');

    Route::put('/akun', [UserController::class, 'updateProfile'])
        ->name('pelanggan.profile.update');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('user', UserController::class)->except(['show']);
});
