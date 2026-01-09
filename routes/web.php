<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PendaftarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/daftar-pmb', [PendaftarController::class, 'create'])->name('pendaftar.create');
    Route::post('/daftar-pmb', [PendaftarController::class, 'store'])->name('pendaftar.store');
    
    // Rute Admin buat verifikasi
    Route::get('/admin/pendaftar', [PendaftarController::class, 'index'])->name('admin.pendaftar.index');
    Route::post('/admin/pendaftar/{id}/verifikasi', [PendaftarController::class, 'verifikasi'])->name('admin.pendaftar.verifikasi');
});

require __DIR__.'/auth.php';
