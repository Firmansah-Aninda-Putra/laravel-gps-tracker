<?php
// File: routes/web.php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MapController;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Map)
Route::get('/', [MapController::class, 'index'])->name('map');

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
    
    // Routes yang memerlukan autentikasi
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/update-gps', [AdminController::class, 'updateGPS'])->name('admin.update-gps');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    });
});

// API untuk get lokasi ambulance
Route::get('/api/ambulance-locations', function () {
    return App\Models\Admin::where('gps_active', true)
        ->select('id', 'name', 'latitude', 'longitude', 'last_updated')
        ->get();
});