<?php

use Illuminate\Support\Facades\Route;

// Halaman utama SEKOLAHKU
Route::view('/', 'beranda.index')->name('beranda');