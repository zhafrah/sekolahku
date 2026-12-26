<?php

use App\Http\Controllers\SekolahController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman utama SEKOLAHKU
Route::view('/', 'beranda.index')->name('beranda');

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
