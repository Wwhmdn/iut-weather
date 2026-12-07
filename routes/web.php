<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GeocodeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () { // routes that require user authentication and email verification
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/geocode', GeocodeController::class)->name('geocode');
});

Route::middleware('auth')->group(function () { // routes that require user authentication
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); // route to edit user profile
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';