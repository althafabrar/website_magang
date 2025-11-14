<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PencatatanTanggalController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Halaman Awal (Welcome)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard (hanya untuk user login)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Route untuk user yang sudah login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Profil pengguna (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ✨ CRUD Pegawai
    Route::resource('pegawai', PegawaiController::class);

    // ✨ CRUD Kendaraan
    Route::resource('kendaraan', KendaraanController::class);

    // ✨ CRUD Transaksi
    Route::resource('transaksi', TransaksiController::class);

    // ✨ CRUD Pencatatan Tanggal
    Route::resource('pencatatan', PencatatanTanggalController::class);
});

/*
|--------------------------------------------------------------------------
| Route Auth (Login, Register, dll)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
