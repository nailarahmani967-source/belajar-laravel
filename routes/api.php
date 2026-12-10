<?php

use App\Http\Controllers\Api\BukuApiController;
use App\Http\Controllers\Api\MahasiswaApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('mahasiswa', MahasiswaApiController::class);
Route::apiResource('buku', BukuApiController::class);