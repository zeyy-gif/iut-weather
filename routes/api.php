<?php

use App\Http\Controllers\ApiWeatherController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('weather', ApiWeatherController::class)->name('api.weather');
});