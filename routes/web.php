<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\paw037controller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [paw037controller::class, 'index'])->name('dashboard');
Route::get('/home', [paw037controller::class, 'home'])->name('home');
Route::get('/ticket', [paw037controller::class, 'ticket'])->name('ticket'); // Halaman Pilih Tiket Awal



// --- 2. FITUR TIKET BROMO (WEB) ---

Route::get('/pemesanan/{jenis}', [paw037controller::class, 'formPemesanan'])->name('tiket.create');
Route::post('/pemesanan-simpan', [paw037controller::class, 'simpanTiket'])->name('tiket.store_tiket');
Route::get('/pembayaran/{id}', [paw037controller::class, 'halamanBayar'])->name('tiket.bayar');
Route::post('/pembayaran-proses/{id}', [paw037controller::class, 'prosesBayar'])->name('tiket.proses_bayar');
Route::get('/riwayat-pembayaran', [paw037controller::class, 'riwayat'])->name('tiket.riwayat');


// --- 3. JALUR API  ---
Route::prefix('api')->group(function () {
    Route::get('/praktikum', [paw037controller::class, 'apiIndex']);
    Route::post('/praktikum', [paw037controller::class, 'store']);
    Route::put('/praktikum/{id}', [paw037controller::class, 'update']);
    Route::delete('/praktikum/{id}', [paw037controller::class, 'destroy']);
});