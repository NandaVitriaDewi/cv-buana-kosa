<?php

use Illuminate\Support\Facades\Route;

// Sementara: akan diganti controller Web/ saat halaman company profile dibuat
Route::get('/', function () {
    return view('welcome');
});

// Sementara: akan dipindah ke routes/admin.php saat panel admin dibuat.
// 'verified' dihapus karena verifikasi email tidak dipakai.
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
