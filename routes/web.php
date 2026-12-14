<?php

use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\ProviderApplicationController as AdminProviderApplicationController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProviderApplicationController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ProviderDashboardController;
use App\Http\Controllers\ProfileController;
use App\Models\Service;
use App\Models\Booking;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services/{id}', [HomeController::class, 'showService'])->whereNumber('id')->name('service.details');
Route::get('/providers', [ProviderController::class, 'index'])->name('providers.index');
Route::get('/providers/{provider}', [ProviderController::class, 'show'])->name('providers.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/my-bookings', [HomeController::class, 'myBookings'])->name('bookings.view');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/messages/{booking}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{booking}', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/provider/dashboard', [ProviderDashboardController::class, 'index'])->name('provider.dashboard');
    Route::patch('/provider/bookings/{booking}/status', [ProviderDashboardController::class, 'updateBookingStatus'])->name('provider.bookings.status');
    Route::get('/become-provider', [ProviderApplicationController::class, 'create'])->name('provider-application.create');
    Route::post('/become-provider', [ProviderApplicationController::class, 'store'])->name('provider-application.store');
    Route::patch('/my-bookings/{booking}/cancel', [HomeController::class, 'cancelBooking'])->name('bookings.cancel');
    Route::get('/bookings', [BookingController::class, 'myBookings'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => view('admin.dashboard', [
        'serviceCount' => Service::count(),
        'activeServiceCount' => Service::active()->count(),
        'bookingCount' => Booking::count(),
        'pendingBookingCount' => Booking::where('status', Booking::STATUS_PENDING)->count(),
    ]))->name('dashboard');
    Route::view('/manage-bookings', 'admin.bookings.index')->name('pages.bookings');
    Route::get('/providers', [AdminProviderApplicationController::class, 'index'])->name('providers.index');
    Route::patch('/providers/{application}', [AdminProviderApplicationController::class, 'update'])->name('providers.update');
    Route::put('/providers/{application}/services', [AdminProviderApplicationController::class, 'updateServices'])->name('providers.services');
    Route::view('/manage-services', 'admin.services.index')->name('pages.services');
    Route::apiResource('services', AdminServiceController::class);
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
});
