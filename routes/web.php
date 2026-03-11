<?php

use App\Http\Controllers\KomentarController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'/*, 'verify.level'*/])->group(function () {
    Route::redirect('/', '/produk');
    Route::post('produk/{produk}/komentar', [KomentarController::class, 'store'])->name('produk.komentar.store');
    Route::post('komentar/{komentar}/balasan', [KomentarController::class, 'reply'])->name('komentar.balasan.store');
    Route::resource('produk', ProdukController::class);
});
