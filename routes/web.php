<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PendaftarController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JalurMasukController;


// 1. Halaman Depan
Route::get('/', function () {
    return view('welcome');
});

// 2. Rute Khusus User yang Sudah Login (Auth)
Route::middleware('auth')->group(function () {
    
    // Dashboard Utama (Sekarang dikontrol oleh DashboardController)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fitur Pendaftaran (Untuk Peserta)
    Route::get('/daftar-pmb', [PendaftarController::class, 'create'])->name('pendaftar.create');
    Route::post('/daftar-pmb', [PendaftarController::class, 'store'])->name('pendaftar.store');
    Route::get('/download-kartu', [PendaftarController::class, 'downloadKartu'])->name('pendaftar.download');

    // 3. Rute Khusus ADMIN (Hanya yang punya role admin)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/pendaftar', [PendaftarController::class, 'index'])->name('admin.pendaftar.index');
      Route::post('/admin/pendaftar/verifikasi/{id}', [PendaftarController::class, 'verifikasi'])->name('admin.pendaftar.verifikasi');
        Route::get('/pendaftar/cetak-kartu/{id}', [PendaftarController::class, 'cetakKartu'])->name('admin.pendaftar.cetak');
        Route::get('/admin/pendaftar/cetak/{id}', [PendaftarController::class, 'cetakKartu'])->name('admin.pendaftar.cetak');
        // ... rute pendaftar yang sudah ada ...
    
    Route::get('/admin/jalur', [JalurMasukController::class, 'index'])->name('admin.jalur.index');
    Route::post('/admin/jalur', [JalurMasukController::class, 'store'])->name('admin.jalur.store');
    Route::delete('/admin/jalur/{id}', [JalurMasukController::class, 'destroy'])->name('admin.jalur.destroy');
    Route::get('/admin/pendaftar/export', [PendaftarController::class, 'exportExcel'])->name('admin.pendaftar.export');
    });
   

    // Tambahkan di dalam group middleware auth
Route::get('/pendaftar/download-sk', [PendaftarController::class, 'cetakSK'])->name('pendaftar.download_sk');
 Route::get('/pendaftaran/download-kartu', [PendaftarController::class, 'downloadKartu'])->name('pendaftar.download');

});

require __DIR__.'/auth.php';