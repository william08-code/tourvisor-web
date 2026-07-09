<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AkomodasiController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\OtaRedirectController;


// Halaman Home
Route::get('/', function () {
    return view('home', ['title' => 'Home']);
})->name('home');

Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Destinations
Route::get('/destinations', function () {
    return view('destinations', ['title' => 'Destinations']);
})->name('destinations');

// Halaman Contact Us
Route::get('/contact-us', function () {
    return view('contact-us', ['title' => 'Contact Us']);
})->name('contact-us');

// Halaman Write Review
Route::get('/accommodations/{slug}/write-review', [ReviewController::class, 'create'])
    ->name('reviews.create');

Route::post('/accommodations/{slug}/write-review', [ReviewController::class, 'store'])
    ->middleware('auth')
    ->name('reviews.store');

// Google Auth
Route::post('/auth/google', [GoogleAuthController::class, 'login'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// User Logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');

// Profile
Route::get('/profile', function () {
    return view('profile', ['title' => 'Profile']);
})->middleware('auth')->name('profile');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

// User Review
Route::middleware(['auth'])->group(function () {
    Route::get('/my-reviews', [ReviewController::class, 'index'])->name('reviews.mine');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

Route::get('/login', function () {
    return redirect('/signin');
})->name('login');

// Search Bar
Route::get('/search', [SearchController::class, 'search'])
    ->name('search');

Route::get('/search/suggest', [SearchController::class, 'suggest']);

// Destinations list
Route::get('/destinations', [DestinasiController::class, 'index'])
    ->name('destinations.index');

// Destinations detail 
Route::get('/destinations/{slug}', [DestinasiController::class, 'show'])
    ->name('destinations.show');

// Accommodation detail
Route::get('/accommodations/{slug}', [AkomodasiController::class, 'show'])
    ->name('accommodations.show');

// Favorite
Route::middleware(['auth'])->group(function () {
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});

Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])
    ->middleware('auth')
    ->name('favorites.toggle');

Route::delete('/favorites/{id_akomodasi}', [FavoriteController::class, 'destroy'])
    ->middleware('auth')
    ->name('favorites.destroy');

// OTA Redirect
Route::post('/redirect/ota', [OtaRedirectController::class, 'store'])
    ->name('redirect.ota');

