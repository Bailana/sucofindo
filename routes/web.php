<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataStokController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\HistoryBarangController;
use App\Http\Controllers\ManajemenUserController;
use App\Http\Controllers\ManajemenBarangController;

Route::get('/', function () {
    return redirect('/login');
});

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/data-stok', [DataStokController::class, 'index'])->name('data-stok');
    Route::get('/barang-masuk', [BarangMasukController::class, 'index'])->name('barang-masuk');
    Route::post('/barang-masuk', [BarangMasukController::class, 'store'])->name('barang-masuk.store');
    Route::put('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'update'])->name('barang-masuk.update');
    Route::delete('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'destroy'])->name('barang-masuk.destroy');
    Route::get('/barang-keluar', [BarangKeluarController::class, 'index'])->name('barang-keluar');
    Route::post('/barang-keluar', [BarangKeluarController::class, 'store'])->name('barang-keluar.store');
    Route::put('/barang-keluar/{barangKeluar}', [BarangKeluarController::class, 'update'])->name('barang-keluar.update');
    Route::delete('/barang-keluar/{barangKeluar}', [BarangKeluarController::class, 'destroy'])->name('barang-keluar.destroy');
    Route::get('/history-barang/{unit}', [HistoryBarangController::class, 'index'])
         ->name('history-barang')
         ->where('unit', 'smo-tank|fire|isps-code|jip|spot-order|aebt|industri|hmpm');
    Route::get('/manajemen-barang', [ManajemenBarangController::class, 'index'])->name('manajemen-barang');
    Route::post('/manajemen-barang', [ManajemenBarangController::class, 'store'])->name('manajemen-barang.store');
    Route::put('/manajemen-barang/{daftarBarang}', [ManajemenBarangController::class, 'update'])->name('manajemen-barang.update');
    Route::delete('/manajemen-barang/{daftarBarang}', [ManajemenBarangController::class, 'destroy'])->name('manajemen-barang.destroy');
    Route::get('/manajemen-user', [ManajemenUserController::class, 'index'])->name('manajemen-user');
    Route::post('/manajemen-user', [ManajemenUserController::class, 'store'])->name('manajemen-user.store');
    Route::put('/manajemen-user/{user}', [ManajemenUserController::class, 'update'])->name('manajemen-user.update');
    Route::delete('/manajemen-user/{user}', [ManajemenUserController::class, 'destroy'])->name('manajemen-user.destroy');
});
