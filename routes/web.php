<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeriodeUktController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\HasilSawController;
use App\Http\Controllers\UjianController;
use App\Http\Controllers\PesertaUjianController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus Admin: kelola data master
    Route::middleware('role:admin')->group(function () {
        Route::resource('kriteria', KriteriaController::class);
        Route::resource('anggota', AnggotaController::class);
        Route::resource('periode-ukt', PeriodeUktController::class);

        // ujian
        Route::resource('ujian', UjianController::class)->except(['create', 'edit', 'show']);
        Route::post('/ujian/{ujian}/mulai', [UjianController::class, 'mulai'])->name('ujian.mulai');
        Route::post('/ujian/{ujian}/selesai', [UjianController::class, 'selesai'])->name('ujian.selesai');

        //Peserta Ujian
        Route::get('/ujian/{ujian}/peserta', [PesertaUjianController::class, 'index'])->name('peserta-ujian.index');
        Route::post('/ujian/{ujian}/peserta', [PesertaUjianController::class, 'store'])->name('peserta-ujian.store');
        Route::delete('/ujian/{ujian}/peserta/{pesertaUjian}', [PesertaUjianController::class, 'destroy'])->name('peserta-ujian.destroy');

        Route::post('/hasil-saw/{ujian}/hitung', [HasilSawController::class, 'hitung'])->name('hasil-saw.hitung');
        Route::put('/hasil-saw/{ujian}/{hasilSaw}/keterangan', [HasilSawController::class, 'updateKeterangan'])->name('hasil-saw.keterangan');
    });

    // Bisa diakses Admin & Pelatih
    Route::middleware('role:admin,pelatih')->group(function () {
        Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
        Route::get('/penilaian/{ujian}/peserta', [PenilaianController::class, 'peserta'])->name('penilaian.peserta');
        Route::get('/penilaian/{ujian}/peserta/{pesertaUjian}/input', [PenilaianController::class, 'create'])->name('penilaian.create');
        Route::post('/penilaian/{ujian}/peserta/{pesertaUjian}/input', [PenilaianController::class, 'store'])->name('penilaian.store');

    Route::get('/hasil-saw', [HasilSawController::class, 'index'])->name('hasil-saw.index');
        Route::get('/hasil-saw/{ujian}', [HasilSawController::class, 'show'])->name('hasil-saw.show');
        Route::get('/hasil-saw/{ujian}/detail', [HasilSawController::class, 'detail'])->name('hasil-saw.detail');
        Route::get('/hasil-saw/{ujian}/export-pdf', [HasilSawController::class, 'exportPdf'])->name('hasil-saw.export-pdf');
        Route::get('/hasil-saw/{ujian}/export-excel', [HasilSawController::class, 'exportExcel'])->name('hasil-saw.export-excel');

    });

    // Hanya Admin yang boleh menjalankan hitung ulang & override keputusan akhir
    Route::middleware('role:admin')->group(function () {
        Route::post('/hasil-saw/hitung', [HasilSawController::class, 'hitung'])->name('hasil-saw.hitung');
        Route::put('/hasil-saw/{hasilSaw}/keterangan', [HasilSawController::class, 'updateKeterangan'])->name('hasil-saw.keterangan');
    });
});