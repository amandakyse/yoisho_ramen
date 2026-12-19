<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Kasir\KasirController;
use App\Http\Controllers\Kitchen\KitchenController;
use App\Http\Controllers\Owner\OwnerController;

// CUSTOMER
Route::get('/', [CustomerController::class, 'index'])->name('customer.menu');
Route::get('/menu/{id}', [CustomerController::class, 'detail'])->name('customer.detail');

Route::get('/keranjang', [CustomerController::class, 'keranjang'])->name('customer.keranjang');
Route::post('/keranjang/tambah/{id}', [CustomerController::class, 'tambahKeranjang'])->name('customer.keranjang.tambah');
Route::post('/keranjang/ubah/{id}', [CustomerController::class, 'ubahJumlah'])->name('customer.keranjang.ubah');
Route::post('/keranjang/hapus/{id}', [CustomerController::class, 'hapusKeranjang'])->name('customer.keranjang.hapus');

// CHECKOUT
Route::get('/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');
Route::post('/checkout/konfirmasi', [CustomerController::class, 'konfirmasiCheckout'])->name('customer.checkout.konfirmasi');

// AUTHENTICATION
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// KASIR
Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [KasirController::class, 'index'])->name('dashboard');

    Route::post('/bayar/{id}', [KasirController::class, 'bayar'])->name('bayar');

    // CETAK STRUK
    Route::get('/struk/{id}', [KasirController::class, 'struk'])->name('struk');

    
});

// KITCHEN
Route::middleware('role:kitchen')->prefix('kitchen')->name('kitchen.')->group(function () {
    Route::get('/dashboard', [KitchenController::class, 'index'])->name('dashboard');
    Route::post('/selesai/{id}', [KitchenController::class, 'selesai'])->name('selesai');
});

// OWNER
Route::middleware('role:owner')->prefix('owner')->name('owner.')->group(function () {

    Route::get('/dashboard', [OwnerController::class, 'index'])->name('dashboard');

    // DASHBOARD DAN MONITORING STOK
Route::get('/hasil-spk', [OwnerController::class, 'hasilSpk'])
    ->name('hasil-spk');

Route::get('/rekomendasi-restok', [OwnerController::class, 'rekomendasiRestok'])
    ->name('rekomendasi-restok');

Route::get('/input-stok', [OwnerController::class, 'inputStok'])
    ->name('input-stok');

Route::post('/input-stok', [OwnerController::class, 'simpanStok'])
    ->name('input-stok.store');

    // PENGELOLAAN BAHAN BAKU
    Route::get('/bahan-baku', [OwnerController::class, 'bahanBaku'])->name('bahan-baku.index');
    Route::post('/bahan-baku', [OwnerController::class, 'storeBahanBaku'])->name('bahan-baku.store');
    Route::get('/bahan-baku/{id}/edit', [OwnerController::class, 'editBahanBaku'])->name('bahan-baku.edit');
    Route::put('/bahan-baku/{id}', [OwnerController::class, 'updateBahanBaku'])->name('bahan-baku.update');
    Route::delete('/bahan-baku/{id}', [OwnerController::class, 'hapusBahanBaku'])->name('bahan-baku.destroy');

    // PENGELOLAAN RESEP MENU
    Route::get('/resep', [OwnerController::class, 'resep'])->name('resep.index');
    Route::get('/resep/tambah', [OwnerController::class, 'createResep'])->name('resep.create');
    Route::post('/resep', [OwnerController::class, 'storeResep'])->name('resep.store');
    Route::get('/resep/{id}/edit', [OwnerController::class, 'editResep'])->name('resep.edit');
    Route::put('/resep/{id}', [OwnerController::class, 'updateResep'])->name('resep.update');
    Route::delete('/resep/{id}', [OwnerController::class, 'hapusResep'])->name('resep.destroy');

    // ESTIMASI PERMINTAAN
    Route::get('/estimasi-permintaan', [OwnerController::class, 'estimasiPermintaan'])
        ->name('estimasi.index');

    Route::post('/estimasi-permintaan/{id}', [OwnerController::class, 'simpanEstimasi'])
        ->name('estimasi.update');
});
