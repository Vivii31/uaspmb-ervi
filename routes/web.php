<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PendaftarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JalurMasukController;

// HALAMAN DEPAN
Route::get('/', function () {
    return view('welcome');
});

// ROUTE LOGIN / REGISTER DLL
require __DIR__.'/auth.php';

// ROUTE KHUSUS USER LOGIN
Route::middleware('auth')->group(function () {

    // DASHBOARD (auto admin/peserta di DashboardController)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // =========================
    // PESERTA (PMB)
    // =========================
    Route::get('/daftar-pmb', [PendaftarController::class, 'create'])->name('pendaftar.create');
    Route::post('/daftar-pmb', [PendaftarController::class, 'store'])->name('pendaftar.store');

    // Download Kartu Registrasi (peserta)
    Route::get('/pendaftar/download-kartu', [PendaftarController::class, 'downloadKartu'])->name('pendaftar.download');

    // Download SK Kelulusan (peserta)
    Route::get('/pendaftar/download-sk', [PendaftarController::class, 'cetakSK'])->name('pendaftar.download_sk');


    // =========================
    // ADMIN
    // =========================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        // DATA SISWA (pendaftar)
        Route::get('/pendaftar', [PendaftarController::class, 'index'])->name('pendaftar.index');

        // DETAIL SISWA (untuk validasi)
        Route::get('/pendaftar/{id}', [PendaftarController::class, 'show'])->name('pendaftar.show');

        // UPDATE STATUS (Pending/Lulus/Tidak Lulus)
        Route::patch('/pendaftar/{id}/status', [PendaftarController::class, 'updateStatus'])->name('pendaftar.status');

        // CETAK KARTU (admin, by id)
        Route::get('/pendaftar/{id}/cetak-kartu', [PendaftarController::class, 'cetakKartu'])->name('pendaftar.cetak');

        // EXPORT DATA
        Route::get('/pendaftar/export', [PendaftarController::class, 'exportExcel'])->name('pendaftar.export');

        // JALUR MASUK (CRUD sederhana)
        Route::get('/jalur', [JalurMasukController::class, 'index'])->name('jalur.index');
        Route::post('/jalur', [JalurMasukController::class, 'store'])->name('jalur.store');
        Route::delete('/jalur/{id}', [JalurMasukController::class, 'destroy'])->name('jalur.destroy');
    });

});
