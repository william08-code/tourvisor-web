<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\AkomodasiController;
use App\Http\Controllers\Api\DestinasiController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\OtaRedirectController;
use App\Http\Controllers\Api\Auth\GoogleAuthController;

Route::prefix('v1')->group(function () {

    // Auth
    Route::post('/auth/google', [GoogleAuthController::class, 'login']);

    // Public
    Route::get('/home', [HomeController::class, 'index']);
    Route::get('/search', [SearchController::class, 'search']);
    Route::get('/search/suggest', [SearchController::class, 'suggest']);
    Route::get('/destinations', [DestinasiController::class, 'index']);
    Route::get('/destinations/{slug}', [DestinasiController::class, 'show']);
    Route::get('/accommodations/{slug}', [AkomodasiController::class, 'show']);
    Route::get('/accommodations/{slug}/reviews', [ReviewController::class, 'indexByAkomodasi']);

    // Protected
    Route::middleware('auth:sanctum')->group(function () {

        // Logout
        Route::post('/logout', [ProfileController::class, 'logout']);

        // Profile
        Route::get('/profile', [ProfileController::class, 'index']);
        Route::post('/profile/update', [ProfileController::class, 'update']);

        // Reviews
        Route::get('/reviews/mine', [ReviewController::class, 'index']);
        Route::post('/accommodations/{slug}/reviews', [ReviewController::class, 'store']);
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

        // Favorites
        Route::get('/favorites', [FavoriteController::class, 'index']);
        Route::post('/favorites/toggle', [FavoriteController::class, 'toggle']);
        Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy']);

        // OTA
        Route::post('/redirect/ota', [OtaRedirectController::class, 'store']);
    });
});
