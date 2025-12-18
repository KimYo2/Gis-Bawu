<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicMapController;

Route::get('/', [PublicMapController::class, 'index'])->name('map.index');
Route::get('/api/locations', [PublicMapController::class, 'getLocations'])->name('api.locations');

use App\Http\Controllers\AuthController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Resource Routes
    Route::resource('locations', \App\Http\Controllers\Admin\LocationController::class);
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
});
