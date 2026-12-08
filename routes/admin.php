<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\SectorController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

// Nama route "dashboard" dipertahankan karena redirect login bawaan Breeze memakainya
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('galleries', GalleryController::class)->except('show');
    Route::resource('sectors', SectorController::class)->except('show');
    Route::resource('inquiries', InquiryController::class)->only(['index', 'show', 'destroy']);
    Route::get('activities', [ActivityLogController::class, 'index'])->name('activities.index');
    Route::delete('activities/purge', [ActivityLogController::class, 'destroyOld'])->name('activities.purge');

    // Konten halaman website (navbar, home, about, ...): /admin/home, /admin/home/hero, dan seterusnya
    Route::prefix('{page}')
        ->where(['page' => implode('|', array_keys(config('site.pages'))), 'section' => '[a-z_]+'])
        ->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('settings.index');
            Route::get('{section}', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('{section}', [SettingController::class, 'update'])->name('settings.update');
            Route::delete('{section}', [SettingController::class, 'reset'])->name('settings.reset');
        });
});
