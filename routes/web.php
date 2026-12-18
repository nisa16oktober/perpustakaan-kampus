<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/buku', [BukuController::class, 'index']);
Route::post('/buku', [BukuController::class, 'store']);
Route::delete('/buku/{id}', [BukuController::class, 'destroy']);
Route::get('/buku/{id}/edit', [BukuController::class, 'edit']);
Route::put('/buku/{id}', [BukuController::class, 'update']);
use App\Http\Controllers\AnggotaController;

Route::get('/anggota', [AnggotaController::class, 'index']);
Route::post('/anggota', [AnggotaController::class, 'store']);
Route::delete('/anggota/{id}', [AnggotaController::class, 'destroy']);

use App\Http\Controllers\PeminjamanController;
Route::get('/peminjaman', [PeminjamanController::class, 'index']);
Route::post('/peminjaman', [PeminjamanController::class, 'store']);
Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy']);
 use App\Http\Controllers\PengembalianController;
 Route::get('/pengembalian', [PengembalianController::class, 'index']);
Route::put('/pengembalian/{id}', [PengembalianController::class, 'update']);
use App\Http\Controllers\RiwayatController;
Route::get('/riwayat', [RiwayatController::class, 'index']);