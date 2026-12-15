
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Middleware\AdminAuth;

// Home Page
Route::get('/', function () {
    return view('welcome');
});

// Customer Booking
Route::post('/booking', [BookingController::class, 'store'])
    ->name('booking.store');

    // Customer Booking Slip
Route::get('/booking-slip/{id}', [BookingController::class, 'showSlip'])
    ->name('booking.slip');

// Customer Booking Status Check
Route::post('/check-booking-status', [BookingController::class, 'checkStatus'])
    ->name('booking.checkStatus');

// Live Booking Notification
Route::get('/live-booking-status', [BookingController::class, 'liveStatus'])
    ->name('booking.liveStatus');

// Admin Login Routes
Route::get('/admin/login', [AdminLoginController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminLoginController::class, 'login'])
    ->name('admin.login.submit');

// Protected Admin Routes
Route::middleware([AdminAuth::class])->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');
    
        // QR Code Booking Verification
Route::get('/admin/verify-booking/{id}', [AdminController::class, 'verifyBooking'])
    ->name('admin.booking.verify');
    
    Route::get('/admin/export-bookings', [AdminController::class, 'exportBookings'])
        ->name('admin.bookings.export');

    Route::post('/admin/booking/{id}/status', [AdminController::class, 'updateStatus'])
        ->name('admin.booking.status');
    
    // Update Barber, Seat and Branch Details
    Route::post('/admin/booking/{id}/details', [AdminController::class, 'updateBookingDetails'])
    ->name('admin.booking.details');

    Route::delete('/admin/booking/{id}', [AdminController::class, 'deleteBooking'])
        ->name('admin.booking.delete');

    Route::post('/admin/logout', [AdminLoginController::class, 'logout'])
        ->name('admin.logout');
});
