<?php

use App\Http\Controllers\KeamananController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanMandiriController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\ProyekMandiriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
//pertemuan15
Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

//pertemuan 16
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});
// tugas mandiri pertemuan 16
Route::prefix('proyek-mandiri')->group(function () {
    Route::get('/', [ProyekMandiriController::class, 'index']);
    Route::get('/hitung/{kode}', [ProyekMandiriController::class, 'hitung']);
});

// pertemuan 17
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

// tugas 17 (laporan mandiri)
Route::prefix('laporan-mandiri')->group(function () {
    Route::get('/', [LaporanMandiriController::class, 'index']);
    Route::get('/pdf', [LaporanMandiriController::class, 'exportPdf']);
    Route::get('/excel', [LaporanMandiriController::class, 'exportExcel']);
});

// pertemuan 19
Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});