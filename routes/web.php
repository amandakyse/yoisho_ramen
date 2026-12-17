<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Kasir\KasirController;
use App\Http\Controllers\Kitchen\KitchenController;
use App\Http\Controllers\Owner\OwnerController;

// CUSTOMER
Route::get('/', [CustomerController::class, 'index'])
    ->name('customer.menu');

Route::get('/menu/{id}', [CustomerController::class, 'detail'])
    ->name('customer.detail');

Route::get('/keranjang', [CustomerController::class, 'keranjang'])
    ->name('customer.keranjang');

Route::post('/keranjang/tambah/{id}', [CustomerController::class, 'tambahKeranjang'])
    ->name('customer.keranjang.tambah');

Route::post('/keranjang/ubah/{id}', [CustomerController::class, 'ubahJumlah'])
    ->name('customer.keranjang.ubah');

Route::post('/keranjang/hapus/{id}', [CustomerController::class, 'hapusKeranjang'])
    ->name('customer.keranjang.hapus');

// AUTHENTICATION
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// KASIR
Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [KasirController::class, 'index'])->name('dashboard');
    Route::post('/bayar/{id}', [KasirController::class, 'bayar'])->name('bayar');
});

// KITCHEN
Route::middleware('role:kitchen')->prefix('kitchen')->name('kitchen.')->group(function () {
    Route::get('/dashboard', [KitchenController::class, 'index'])->name('dashboard');
    Route::post('/selesai/{id}', [KitchenController::class, 'selesai'])->name('selesai');
});

// OWNER
Route::middleware('role:owner')->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'index'])->name('dashboard');
});
