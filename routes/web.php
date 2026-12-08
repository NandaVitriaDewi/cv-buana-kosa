<?php

use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\GalleryController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\InquiryController;
use App\Http\Controllers\Web\SectorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [AboutController::class, 'index'])->name('about');

Route::get('/layanan', [SectorController::class, 'index'])->name('sectors.index');
Route::get('/layanan/{slug}', [SectorController::class, 'show'])->name('sectors.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');

Route::get('/kontak', [InquiryController::class, 'create'])->name('inquiries.create');
Route::post('/kontak', [InquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('inquiries.store');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
