<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\Admin\AdminKatalogController;
use App\Http\Controllers\Admin\AdminPaketController;

// ==================== HALAMAN CUSTOMER ====================
Route::get('/', [PaketController::class, 'beranda'])->name('home');
Route::get('/katalog', [KatalogController::class, 'Get_All_Katalog'])->name('katalog.index');

// Halaman Paket Layanan, Rekomendasi & Detail Paket
Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
Route::get('/paket/rekomendasi', [PaketController::class, 'rekomendasi'])->name('paket.rekomendasi');
Route::get('/paket/{id}', [PaketController::class, 'show'])->whereNumber('id')->name('paket.show');

// ==================== HALAMAN ADMIN ====================
Route::prefix('admin')->name('admin.')->group(function () {
    // Kelola Katalog
    Route::get('/katalog', [AdminKatalogController::class, 'index'])->name('katalog.index');
    Route::post('/katalog', [AdminKatalogController::class, 'store'])->name('katalog.store');
    Route::match(['put', 'patch'], '/katalog/{id}', [AdminKatalogController::class, 'update'])->whereNumber('id')->name('katalog.update');
    Route::delete('/katalog/{id}', [AdminKatalogController::class, 'destroy'])->whereNumber('id')->name('katalog.destroy');

    // Kelola Kategori
    Route::post('/kategori', [AdminKatalogController::class, 'storeKategori'])->name('kategori.store');
    Route::match(['put', 'patch'], '/kategori/{id}', [AdminKatalogController::class, 'updateKategori'])->whereNumber('id')->name('kategori.update');
    Route::delete('/kategori/{id}', [AdminKatalogController::class, 'destroyKategori'])->whereNumber('id')->name('kategori.destroy');

    // Kelola Paket Fotografi
    Route::get('/paket', [AdminPaketController::class, 'index'])->name('paket.index');
    Route::post('/paket', [AdminPaketController::class, 'store'])->name('paket.store');
    Route::match(['put', 'patch'], '/paket/{id}', [AdminPaketController::class, 'update'])->whereNumber('id')->name('paket.update');
    Route::delete('/paket/{id}', [AdminPaketController::class, 'destroy'])->whereNumber('id')->name('paket.destroy');
});