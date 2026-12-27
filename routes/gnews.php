<?php

use hexa_package_gnews\Http\Controllers\GNewsController;
use hexa_package_gnews\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| GNews Package Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['web', 'auth', 'locked', 'system_lock', 'two_factor', 'role'])->group(function () {
    // Raw dev view
    Route::get('/gnews', [GNewsController::class, 'raw'])->name('gnews.index');
    Route::get('/raw-gnews', [GNewsController::class, 'raw'])->name('gnews.raw');

    // Settings
    Route::get('/settings/gnews', [SettingsController::class, 'index'])->name('settings.gnews');
    Route::post('/settings/gnews/save', [GNewsController::class, 'saveSettings'])->name('settings.gnews.save');
    Route::post('/settings/gnews/test', [SettingsController::class, 'test'])->name('settings.gnews.test');

    // API endpoints (shared by raw and production views)
    Route::post('/gnews/search', [GNewsController::class, 'searchArticles'])->name('gnews.search');
});
