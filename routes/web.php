<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\AuthController;

// Rute Halaman Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman utama diarahkan langsung ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route untuk Admin dan Petugas (Bisa lihat, tambah, ubah)
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
    Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
    Route::get('/pasien/{id}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
    Route::put('/pasien/{id}', [PasienController::class, 'update'])->name('pasien.update');
});

// Route KHUSUS ADMIN (Hanya admin yang boleh menghapus data)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/pasien/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');
});

// Endpoint API publik (tanpa login) untuk TP Modul 5
Route::get('/api/pasien-public', function () {
    return \App\Models\Pasien::all();
});
