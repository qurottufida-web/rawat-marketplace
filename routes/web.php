<?php

use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\PublicController;
use App\Http\Controllers\Web\ProviderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/explore', [PublicController::class, 'explore'])->name('explore');
Route::view('/about', 'pages.about')->name('about');
Route::redirect('/for-providers', '/about#penyedia')->name('providers');
Route::get('/p/{slug}', [PublicController::class, 'show'])->name('business.show');
Route::post('/p/{slug}/report', [PublicController::class, 'report'])->middleware('throttle:3,10,web1')->name('business.report');
Route::view('/review', 'pages.review')->name('review');
Route::post('/review', [PublicController::class, 'review'])->middleware('throttle:5,10,web2')->name('review.store');

Route::middleware('guest')->group(function () {
    Route::view('/lupa-sandi', 'auth.forgot')->name('password.help');
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1,web3');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1,web4');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/toko', [DashboardController::class, 'shop'])->middleware('role:provider')->name('shop');
    Route::get('/ulasan-saya', [DashboardController::class, 'reviews'])->middleware('role:customer,provider')->name('my.reviews');
    Route::middleware('role:customer,provider')->prefix('chat')->name('chat.')->group(function () {
        $chat = \App\Http\Controllers\Web\ChatController::class;
        Route::get('/', [$chat, 'index'])->name('index');
        Route::get('/{business:id}/{customer}', [$chat, 'show'])->name('show')->withoutScopedBindings();
        Route::get('/{business:id}/{customer}/baru', [$chat, 'poll'])->name('poll')->withoutScopedBindings();
        Route::post('/{business:id}/{customer}', [$chat, 'send'])->middleware('throttle:30,1,chat')->name('send')->withoutScopedBindings();
    });
    Route::view('/akun', 'pages.account')->name('account');
    Route::post('/akun', [\App\Http\Controllers\Web\AccountController::class, 'update'])->name('account.update');
    Route::post('/akun/sandi', [\App\Http\Controllers\Web\AccountController::class, 'password'])->middleware('throttle:5,1,pw')->name('account.password');
    Route::post('/bookings/{booking}/ulasan', [DashboardController::class, 'review'])->middleware(['role:customer', 'throttle:5,10,own'])->name('bookings.review');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/bookings', [DashboardController::class, 'store'])->middleware('role:customer')->name('bookings.store');
    Route::get('/bookings/{booking}', [DashboardController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}', [DashboardController::class, 'update'])->name('bookings.update');

    Route::middleware('role:provider')->prefix('provider')->name('provider.')->group(function () {
        Route::post('/profile', [ProviderController::class, 'profile'])->name('profile');
        Route::post('/services', [ProviderController::class, 'storeService'])->name('services.store');
        Route::put('/services/{id}', [ProviderController::class, 'updateService'])->name('services.update');
        Route::delete('/services/{id}', [ProviderController::class, 'destroyService'])->name('services.destroy');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/{section}', [AdminController::class, 'index'])->name('index');
        Route::post('/businesses/{business}', [AdminController::class, 'business'])->name('business');
        Route::post('/users/{user}', [AdminController::class, 'user'])->name('user');
        Route::post('/users/{user}/reset', [AdminController::class, 'resetPassword'])->name('user.reset');
        Route::post('/services/{service}', [AdminController::class, 'service'])->name('service');
        Route::post('/reviews/{review}', [AdminController::class, 'review'])->name('review');
        Route::delete('/reviews/{review}', [AdminController::class, 'deleteReview'])->name('review.delete');
        Route::post('/reports/{report}', [AdminController::class, 'report'])->name('report');
        Route::post('/{type}/save/{id?}', [AdminController::class, 'saveTaxonomy'])->name('tax.save');
        Route::delete('/{type}/delete/{id}', [AdminController::class, 'deleteTaxonomy'])->name('tax.delete');
    });
});
