<?php

use App\Http\Controllers\ApiWeatherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('weather', ApiWeatherController::class)->name('api.weather'); // route for retrieving weather data based on the latitude and longitude provided in the request
});

