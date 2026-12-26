<?php
use App\Http\Controllers\SekolahController;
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