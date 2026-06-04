<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\DriverAccountController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerAccountController;

Route::middleware('firebase.auth')->group(function () {
    Route::middleware('role:driver')->group(function () {
        Route::post('/driver/go-online', [DriverController::class, 'goOnline'])->name('driver.goOnline');
        Route::post('/driver/go-offline', [DriverController::class, 'goOffline'])->name('driver.goOffline');
        Route::post('/driver/update-location', [DriverController::class, 'updateLocation'])->name('driver.updateLocation');
        
        Route::post('/driver/create-profile', [DriverAccountController::class, 'createProfile'])->name('driver.createProfile');
        Route::get('/driver/get-profile-card', [DriverAccountController::class, 'getProfileCard'])->name('driver.getProfileCard');
        Route::get('/driver/get-user-info', [DriverAccountController::class, 'getUserInfo'])->name('driver.getUserInfo');

        Route::post('/driver/bookings/{bookingID}/accept', [DriverController::class , 'acceptBooking'])->name('driver.acceptBooking');
        Route::post('/driver/bookings/start-trip', [DriverController::class, 'startTrip'])->name('driver.startTrip');
        Route::post('/driver/booking/end-trip', [DriverController::class, 'endTrip'])->name('driver.endTrip');
    });

    Route::middleware('role:customer')->group(function () {
        Route::post('/customer/create-booking', [CustomerController::class, 'createBooking'])->name('customer.createBooking');
        Route::post('/customer/cancel-booking', [CustomerController::class, 'cancelBooking'])->name('customer.cancelBooking');
        Route::post('/customer/cancel-trip', [CustomerController::class, 'cancelTrip'])->name('customer.cancelTrip');
    });

});

Route::post('/create-user-account', [CustomerAccountController::class, 'createUserAccount'])->name('createUserAccount');
Route::post('/create-driver-account', [DriverAccountController::class, 'createDriverAccount'])->name('createDriverAccount');
Route::get('/customer/sendMessage', [CustomerController::class, 'sendMessage'])->name('customer.sendMessage');