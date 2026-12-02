<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KegiatanController;
use Illuminate\Support\Facades\Route;

// Hanya untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Hanya untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('home');
    })->name('home');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // CRUD Kategori (tanpa halaman show)
    Route::resource('kategori', KategoriController::class)->except('show');

    // CRUD Kegiatan
    Route::resource('kegiatan', KegiatanController::class);
});