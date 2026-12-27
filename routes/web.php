<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\KostPublicController;
use App\Http\Controllers\PemilikController;
use Illuminate\Support\Facades\Route;

// Public & Mahasiswa (Before Login)
Route::get('/', [KostPublicController::class, 'beranda'])->name('home');
Route::get('/cari-kost', [KostPublicController::class, 'index'])->name('kost.cari');
Route::get('/kost/{id}', [KostPublicController::class, 'show'])->name('kost.show');
Route::view('/tentang-kami', 'public.tentang')->name('tentang');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Mahasiswa (After Login)
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [BookingController::class, 'dashboard'])->name('dashboard');
    Route::get('/favorit', [BookingController::class, 'favorit'])->name('favorit');
    Route::post('/favorit/{id_kost}', [BookingController::class, 'toggleFavorit'])->name('favorit.toggle');
    Route::delete('/favorit/{id_kost}', [BookingController::class, 'destroyFavorit'])->name('favorit.destroy');
    Route::get('/profil', [AuthController::class, 'profil'])->name('profil');
    Route::put('/profil', [AuthController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [AuthController::class, 'updatePassword'])->name('profil.password');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings');
    Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('booking.show');
    Route::get('/booking/{id_kamar}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/{id_kamar}', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/booking/{id}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
});

// Pemilik Kost
Route::middleware(['auth', 'role:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/dashboard', [PemilikController::class, 'dashboard'])->name('dashboard');
    Route::get('/kosts', [PemilikController::class, 'kostList'])->name('kosts');
    Route::get('/fotos', [PemilikController::class, 'fotoList'])->name('fotos');
    Route::get('/kamar', [PemilikController::class, 'kamarList'])->name('kamar');
    Route::get('/profil', [PemilikController::class, 'profil'])->name('profil');
    Route::put('/profil', [PemilikController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [AuthController::class, 'updatePassword'])->name('profil.password');
    Route::get('/kost/create', [PemilikController::class, 'createKost'])->name('kost.create');
    Route::post('/kost', [PemilikController::class, 'storeKost'])->name('kost.store');
    Route::get('/kost/{id}', [PemilikController::class, 'showKost'])->name('kost.show');
    Route::get('/kost/{id}/edit', [PemilikController::class, 'editKost'])->name('kost.edit');
    Route::put('/kost/{id}', [PemilikController::class, 'updateKost'])->name('kost.update');
    Route::post('/kost/{id}/toggle-tayang', [PemilikController::class, 'toggleTayang'])->name('kost.toggle_tayang');

    Route::post('/kost/{id_kost}/kamar', [PemilikController::class, 'storeKamar'])->name('kamar.store');
    Route::put('/kamar/{id_kamar}', [PemilikController::class, 'updateKamar'])->name('kamar.update');
    Route::delete('/kamar/{id_kamar}', [PemilikController::class, 'destroyKamar'])->name('kamar.destroy');

    Route::post('/kost/{id_kost}/foto', [PemilikController::class, 'storeFoto'])->name('foto.store');
    Route::delete('/foto/{id_foto}', [PemilikController::class, 'destroyFoto'])->name('foto.destroy');

    Route::get('/bookings', [PemilikController::class, 'bookings'])->name('bookings');
    Route::get('/bookings/{id}', [PemilikController::class, 'bookingDetail'])->name('booking.show');
    Route::post('/booking/{id}/terima', [PemilikController::class, 'terimaBooking'])->name('booking.terima');
    Route::post('/booking/{id}/tolak', [PemilikController::class, 'tolakBooking'])->name('booking.tolak');
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/verifikasi', [AdminController::class, 'verifikasi'])->name('verifikasi');
    Route::post('/kost/{id}/setuju', [AdminController::class, 'setujuKost'])->name('kost.setuju');
    Route::post('/kost/{id}/kembalikan', [AdminController::class, 'kembalikanKost'])->name('kost.kembalikan');
    Route::get('/kosts', [AdminController::class, 'kostList'])->name('kosts');
    Route::get('/kost/{id}', [AdminController::class, 'kostDetail'])->name('kost.detail');
    Route::post('/kost/{id}/toggle-tayang', [AdminController::class, 'toggleStatusTayang'])->name('kost.toggle_tayang');
    Route::get('/pengguna', [AdminController::class, 'penggunaList'])->name('pengguna');
    Route::post('/pengguna/pemilik', [AdminController::class, 'storePemilik'])->name('pengguna.store_pemilik');
    Route::post('/pengguna/{id}/toggle-status', [AdminController::class, 'toggleStatusAkun'])->name('pengguna.toggle_status');
});
