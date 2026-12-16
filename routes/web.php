<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\PanelController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProviderApplicationController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [HomeController::class, 'index'])->name('services');
Route::get('/services/{id}', [HomeController::class, 'showService'])->whereNumber('id')->name('service.details');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [AccountController::class, 'show'])->name('profile');
    Route::patch('/profile', [AccountController::class, 'update'])->name('profile.update');
    Route::post('/applications', [ProviderApplicationController::class, 'store'])->name('apply');
    Route::post('/services/{service}/favorite', [AccountController::class, 'favorite'])->name('favorite');
    Route::post('/services/{service}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/reviews/{review}/like', [ReviewController::class, 'react'])->whereNumber('review')->name('reviews.like');
    Route::post('/reviews/{review}/reply', [ReviewController::class, 'react'])->whereNumber('review')->name('reviews.reply');
    Route::get('/messages/{service?}/{customer?}', [MessageController::class, 'index'])->whereNumber('customer')->name('messages');
    Route::post('/messages/{service}/{customer}', [MessageController::class, 'store'])->whereNumber('customer')->name('messages.store');
    Route::get('/services/{service}/book', [HomeController::class, 'appointment'])->name('appointment');
    Route::get('/bookings/{booking}/record', [HomeController::class, 'record'])->name('bookings.record');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/my-bookings', [HomeController::class, 'myBookings'])->name('bookings.view');
    Route::get('/bookings', [BookingController::class, 'myBookings'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [PanelController::class, 'dashboard'])->name('dashboard');
    Route::apiResource('services', AdminServiceController::class);
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
});
