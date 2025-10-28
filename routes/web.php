<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\TamuController;

Route::get('/form', [MahasiswaController::class, 'form']);
Route::post('/simpan', [MahasiswaController::class, 'simpan']);
Route::get('/daftar-tamu', [MahasiswaController::class, 'daftar']);

Route::get('/formTamu', [TamuController::class, 'formTamu']);
Route::post('/simpanTamu', [TamuController::class, 'simpanTamu']);
Route::get('/daftar-tamu', [TamuController::class, 'daftarTamu']);