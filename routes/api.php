<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CatalogController;
use Illuminate\Support\Facades\Route;

// C1 & C5: kontrak lengkap ada di docs/API.md
Route::middleware('throttle:120,1,api1')->group(function () {
    Route::get('/cities', [CatalogController::class, 'cities']);
    Route::get('/categories', [CatalogController::class, 'categories']);
    Route::get('/businesses', [CatalogController::class, 'index']);
    Route::get('/businesses/{slug}', [CatalogController::class, 'show']);
    Route::get('/businesses/{slug}/slots', [CatalogController::class, 'slots']);
});

Route::post('/login', [BookingController::class, 'login'])->middleware('throttle:10,1,api2');
Route::post('/reviews/{review}/like', [BookingController::class, 'like'])->middleware('throttle:60,1,like');
Route::post('/reviews', [BookingController::class, 'review'])->middleware('throttle:5,10,api3');

Route::middleware(['api.token', 'throttle:60,1,api4'])->group(function () {
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::patch('/bookings/{booking}', [BookingController::class, 'update']);
});
