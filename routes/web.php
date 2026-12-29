<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\DriverController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'home']);

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::get('/verify-otp', [AuthController::class, 'showOtpForm']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::middleware('throttle:10,1')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
        Route::post('/login', [AuthController::class, 'login']);
    });
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [AuthController::class, 'userDashboard']);
    Route::post('/book-bus/{bus}', [BookingController::class, 'store']);
    Route::get('/my-bookings', [BookingController::class, 'myBookings']);
    Route::delete('/my-bookings/{booking}', [BookingController::class, 'cancel']);
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');

    Route::name('admin.')->group(function () {
        Route::resource('buses', BusController::class)->except('show');
        Route::resource('drivers', DriverController::class)->except('show');
    });

    Route::get('/bookings', [BookingController::class, 'adminBookings']);
    Route::get('/approvedbookings', [BookingController::class, 'approvedBookings']);
    Route::post('/bookings/{booking}/approve', [BookingController::class, 'approve']);
    Route::post('/bookings/{booking}/reject', [BookingController::class, 'reject']);
});
