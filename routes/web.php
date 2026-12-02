<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

// HALAMAN UTAMA PELANGGAN
Route::get('/', function () {
    return view('pelanggan.home');
})->name('home');

// HALAMAN KATEGORI (langsung kirim semua produk)
Route::get('/kategori', [ProductController::class, 'kategori'])
    ->name('kategori');

// HALAMAN KATALOG PRODUK
Route::get('/produk', [ProductController::class, 'katalog'])
    ->name('produk');

// DETAIL PRODUK
Route::get('/produk/{id}', [ProductController::class, 'detail'])
    ->whereNumber('id')
    ->name('produk.detail');

// HALAMAN LOGIN KHUSUS ADMIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

// PROSES LOGIN ADMIN
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// REGISTRASI (sementara dipertahankan)
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// DASHBOARD ADMIN
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// LOGOUT ADMIN
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

    Route::get('/pesan', [OrderController::class, 'create'])->name('orders.create');
Route::post('/pesan', [OrderController::class, 'store'])->name('orders.store');
Route::get('/riwayat-pesanan', [OrderController::class, 'riwayat'])->name('orders.riwayat');
// PENGELOLAAN PRODUK OLEH ADMIN
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('products', ProductController::class)
            ->except(['show']);
    });