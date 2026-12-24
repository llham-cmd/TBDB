<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\Admin\AdminKatalogController;
use App\Http\Controllers\Admin\AdminPaketController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPesananController;
use App\Http\Controllers\Admin\AdminLaporanController;
use App\Http\Controllers\Admin\AdminJadwalController;
use App\Http\Controllers\Admin\AdminMembershipController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\Admin\AdminProfilController;
use App\Http\Controllers\ProfilController;


// ==================== AUTHENTIKASI ====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
Route::get('/lupa-password', [AuthController::class, 'showLupaPassword'])->name('password.request');
Route::post('/lupa-password/cek-email', [AuthController::class, 'cekEmailLupaPassword'])->name('password.email');
Route::post('/lupa-password/reset', [AuthController::class, 'resetPassword'])->name('password.update');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==================== HALAMAN CUSTOMER ====================
Route::get('/', [PaketController::class, 'beranda'])->name('home');
Route::get('/katalog', [KatalogController::class, 'Get_All_Katalog'])->name('katalog.index');

// Halaman Paket Layanan, Rekomendasi & Detail Paket
Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
Route::get('/paket/rekomendasi', [PaketController::class, 'rekomendasi'])->name('paket.rekomendasi');
Route::get('/paket/{id}', [PaketController::class, 'show'])->whereNumber('id')->name('paket.show');

// Halaman Formulir Pemesanan & Rincian Pesanan
Route::get('/pemesanan/{id}', [PemesananController::class, 'create'])->whereNumber('id')->name('pemesanan.create');
Route::post('/pemesanan', [PemesananController::class, 'store'])->name('pemesanan.store');
Route::get('/pemesanan/rincian/{id}', [PemesananController::class, 'show'])->whereNumber('id')->name('pemesanan.show');
Route::get('/pemesanan/bayar/{id}', [PemesananController::class, 'bayar'])->whereNumber('id')->name('pemesanan.bayar');
Route::get('/pemesanan/bayar/{id}/cek-status', [PemesananController::class, 'cekStatus'])->whereNumber('id')->name('pemesanan.bayar.cek');
Route::post('/midtrans/webhook', [PemesananController::class, 'webhook'])->name('midtrans.webhook');
Route::post('/pemesanan/bayar/{id}', [PemesananController::class, 'prosesBayar'])->whereNumber('id')->name('pemesanan.bayar.proses');
Route::get('/pemesanan/invoice/{id}', [PemesananController::class, 'invoice'])
    ->whereNumber('id')
    ->name('pemesanan.invoice');
    
// Halaman Membership
Route::get('/membership', [MembershipController::class, 'index'])->name('membership.index');
Route::get('/membership/daftar', [MembershipController::class, 'daftar'])->name('membership.daftar');
Route::post('/membership/daftar', [MembershipController::class, 'storeDaftar'])->name('membership.daftar.store');
Route::post('/membership/klaim/{id}', [MembershipController::class, 'klaimVoucher'])->whereNumber('id')->name('membership.klaim');

// Halaman Riwayat Pesanan
Route::get('/riwayat-pesanan', [PemesananController::class, 'riwayat'])->name('riwayat.index');

// Halaman Profil
Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
Route::put('/profil', [ProfilController::class, 'updateProfil'])->name('profil.update');
Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');


// ==================== HALAMAN ADMIN ====================
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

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

    // Kelola Pesanan
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::put('/pesanan/{id}/status', [AdminPesananController::class, 'updateStatus'])->name('pesanan.updateStatus');
    Route::patch('/pesanan/{id}/batalkan', [AdminPesananController::class, 'batalkan'])->name('pesanan.batalkan');

    // Kelola Laporan
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');

    // Kelola Jadwal Libur
    Route::get('/jadwal', [AdminJadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal', [AdminJadwalController::class, 'store'])->name('jadwal.store');

    // Kelola Membership
    Route::get('/membership', [AdminMembershipController::class, 'index'])->name('membership.index');
    Route::put('/membership/level/{id}', [AdminMembershipController::class, 'updateLevel'])->name('membership.level.update');
    Route::post('/membership/voucher', [AdminMembershipController::class, 'storeVoucher'])->name('membership.voucher.store');
    Route::put('/membership/voucher/{id}', [AdminMembershipController::class, 'updateVoucher'])->name('membership.voucher.update');
    Route::delete('/membership/voucher/{id}', [AdminMembershipController::class, 'destroyVoucher'])->name('membership.voucher.destroy');
    Route::put('/membership/poin/{id}', [AdminMembershipController::class, 'updatePoin'])->name('membership.poin.update');

    // Kelola Profil Admin
    Route::get('/profil', [AdminProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [AdminProfilController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [AdminProfilController::class, 'updatePassword'])->name('profil.password');
});
