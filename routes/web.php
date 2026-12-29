<?php

use App\Http\Controllers\SekolahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetaController;

// Halaman utama SEKOLAHKU
Route::view('/', 'beranda.index')->name('beranda');

// Peta, filter, dan rekomendasi sekolah
Route::get('/peta', [PetaController::class, 'index'])
    ->name('peta.index');

// Daftar sekolah
Route::get('/sekolah', [SekolahController::class, 'index'])
    ->name('sekolah.index');

// Detail sekolah wajib login
Route::get('/sekolah/{id}', [SekolahController::class, 'show'])
    ->middleware('auth')
    ->name('sekolah.detail');

// Login dan Registrasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard Admin
Route::get('/admin', [AuthController::class, 'adminDashboard'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

// Pendaftaran calon siswa
Route::get('/pendaftaran', [PendaftaranController::class, 'create'])
    ->name('pendaftaran.create');

Route::post('/pendaftaran', [PendaftaranController::class, 'store'])
    ->name('pendaftaran.store');

Route::get('/pendaftaran-sukses', [PendaftaranController::class, 'sukses'])
    ->name('pendaftaran.sukses');

// Halaman pendaftaran khusus admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/pendaftaran', [PendaftaranController::class, 'adminIndex'])
        ->name('pendaftaran.admin');

    Route::patch('/admin/pendaftaran/{id}', [PendaftaranController::class, 'updateStatus'])
        ->name('pendaftaran.updateStatus');
});