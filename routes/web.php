<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\StaffController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [HomeController::class, 'services'])->name('services.index');
Route::get('/services/{service}', [HomeController::class, 'serviceDetail'])->name('services.show');

// Info Pages
Route::get('/about', [InfoController::class, 'about'])->name('info.about');
Route::get('/privacy-policy', [InfoController::class, 'privacy'])->name('info.privacy');
Route::get('/terms-and-conditions', [InfoController::class, 'terms'])->name('info.terms');
Route::get('/faq', [InfoController::class, 'faq'])->name('info.faq');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Profile (simple redirect)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Customer Routes
    Route::middleware('role:customer')->group(function () {
        Route::get('/dashboard', function () {
            return redirect()->route('bookings.index');
        });
        
        Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store', 'show']);
        Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::get('/bookings/{booking}/invoice', [BookingController::class, 'downloadInvoice'])->name('bookings.invoice');
    });

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Bookings Management
        Route::get('bookings/calendar', [BookingManagementController::class, 'calendar'])->name('bookings.calendar');
        Route::resource('bookings', BookingManagementController::class)->only(['index', 'show']);
        Route::post('bookings/{booking}/approve', [BookingManagementController::class, 'approve'])->name('bookings.approve');
        Route::post('bookings/{booking}/reject', [BookingManagementController::class, 'reject'])->name('bookings.reject');
        Route::post('bookings/{booking}/update-status', [BookingManagementController::class, 'updateStatus'])->name('bookings.update-status');
        
        // Services Management
        Route::resource('services', ServiceController::class);

        // Staff Management
        Route::resource('staffs', StaffController::class);
    });
});

require __DIR__.'/auth.php';

