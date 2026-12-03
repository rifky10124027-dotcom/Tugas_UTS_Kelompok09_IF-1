<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\CatatanController; 
use Illuminate\Support\Facades\Route;

// Hanya untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Hanya untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // CRUD Kategori (tanpa halaman show)
    Route::resource('kategori', KategoriController::class)->except('show');

    // CRUD Kegiatan
    Route::resource('kegiatan', KegiatanController::class);
	
	// Checklist milik sebuah kegiatan
	Route::post('kegiatan/{kegiatan}/checklist', [ChecklistController::class, 'store'])->name('checklist.store');
	Route::get('checklist/{checklist}/edit', [ChecklistController::class, 'edit'])->name('checklist.edit');
	Route::put('checklist/{checklist}', [ChecklistController::class, 'update'])->name('checklist.update');
	Route::patch('checklist/{checklist}/toggle', [ChecklistController::class, 'toggle'])->name('checklist.toggle');
	Route::delete('checklist/{checklist}', [ChecklistController::class, 'destroy'])->name('checklist.destroy');

	// Catatan milik sebuah kegiatan
	Route::post('kegiatan/{kegiatan}/catatan', [CatatanController::class, 'store'])->name('catatan.store');
	Route::get('catatan/{catatan}/edit', [CatatanController::class, 'edit'])->name('catatan.edit');
	Route::put('catatan/{catatan}', [CatatanController::class, 'update'])->name('catatan.update');
	Route::delete('catatan/{catatan}', [CatatanController::class, 'destroy'])->name('catatan.destroy');
});