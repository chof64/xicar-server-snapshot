<?php

use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\CustomerProfileController;
use App\Http\Controllers\Driver\DriverCreditsController;
use App\Http\Controllers\Driver\DriverProfileController;
use App\Http\Controllers\Driver\VehicleController;
use App\Http\Controllers\Driver\DriverController;
use App\Http\Controllers\Account\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.user', 'maintenance'])->group(function () {
    Route::prefix('/driver/me')->name('driver.')->group(function () {
        Route::get('/', [DriverProfileController::class, 'basicDetails'])->name('basicDetails');
        Route::get('/context', [DriverProfileController::class, 'getContext'])->name('context');
        Route::post('/submit-profile', [DriverProfileController::class, 'submitProfile'])->name('submitProfile');
        Route::get('/full', [DriverProfileController::class, 'fullDetails'])->name('fullDetails');
        Route::get('/profile-card', [DriverProfileController::class, 'profileCard'])->name('driverCard');
        Route::post('/update-application', [DriverProfileController::class, 'updateApplication'])->name('updateApplication');
    });

    Route::prefix('/driver/me/vehicles')->name('driver.vehicles.')->group(function () {
        Route::get('/', [VehicleController::class, 'getVehicles'])  ->name('index');
        Route::post('/', [VehicleController::class, 'createVehicle'])->name('store');
        Route::get('/{vehicleID}', [VehicleController::class, 'viewVehicle'])  ->name('show');
        Route::put('/{vehicleID}', [VehicleController::class, 'updateVehicle'])->name('update');
        Route::delete('/{vehicleID}', [VehicleController::class, 'deleteVehicle'])->name('destroy');
    });
    
    Route::middleware('service:driver')->group(function () {
        Route::prefix('/driver')->name('driver.')->group(function () {
            Route::post('/go-online', [DriverController::class, 'goOnline'])->name('goOnline');
            Route::post('/go-offline', [DriverController::class, 'goOffline'])->name('goOffline');
            Route::post('/update-location', [DriverController::class, 'updateLocation'])->name('updateLocation');
        });

        Route::prefix('/driver/bookings')->name('driver.bookings.')->group(function () {
            Route::get('/', [DriverController::class, 'getBookingHistory'])->name('getBookingHistory');
            Route::post('/{bookingID}/accept', [DriverController::class, 'acceptBooking'])->name('acceptBooking');
            Route::post('/{bookingID}/decline', [DriverController::class, 'declineBooking'])->name('declineBooking');
            Route::post('/start-trip', [DriverController::class, 'startTrip'])->name('startTrip');
            Route::post('/arrived', [DriverController::class, 'arrived'])->name('arrived');
            Route::post('/end-trip', [DriverController::class, 'endTrip'])->name('endTrip');
            Route::post('/cancel-trip', [DriverController::class, 'cancelTrip'])->name('cancelTrip');
            Route::post('/send-message', [DriverController::class, 'sendMessage'])->name('sendMessage');
        });
    });

    Route::prefix('/customer/me')->name('customer.')->group(function () {
        Route::post('/update', [CustomerProfileController::class, 'updateOrCreateProfile'])->name('updateOrCreateProfile');
    });

    Route::middleware('service:customer')->group(function () {
        Route::prefix('/customer/me')->name('customer.')->group(function () {
            Route::get('/', [CustomerProfileController::class, 'details'])->name('details');
            Route::get('/context', [CustomerProfileController::class, 'getContext'])->name('context');
        });

        Route::prefix('/customer/bookings')->name('customer.bookings.')->group(function () {
            Route::get('/', [CustomerController::class, 'getBookingHistory'])->name('history');
            Route::get('/{bookingID}', [CustomerController::class, 'getBookingDetails'])->name('details');
            Route::post('/create-booking', [CustomerController::class, 'createBooking'])->name('createBooking');
            Route::post('/cancel-booking', [CustomerController::class, 'cancelBooking'])->name('cancelBooking');
            Route::post('/cancel-trip', [CustomerController::class, 'cancelTrip'])->name('cancelTrip');
            Route::post('/send-message', [CustomerController::class, 'sendMessage'])->name('sendMessage');
            Route::post('/submit-report', [CustomerController::class, 'submitBookingReport'])->name('submitBookingReport');
            Route::post('/{bookingID}/submit-rating', [CustomerController::class, 'submitBookingRating'])->name('submitBookingRating');
        });

        Route::prefix('/customer/credits')->name('customer.credits.')->group(function () {
            Route::get('/', [DriverCreditsController::class, 'dashboard'])->name('dashboard');
            Route::get('/transaction-history', [DriverCreditsController::class, 'transactionHistory'])->name('transactionHistory');
        });

        Route::post('/customer/route-estimates', [\App\Http\Controllers\RoutingController::class, 'getEstimates'])->name('customer.routeEstimates');
        Route::post('/customer/route-eta', [\App\Http\Controllers\RoutingController::class, 'calculateEta'])->name('customer.routeEta');
    });
});

Route::middleware('maintenance')->group(function () {
    Route::prefix('/auth')->name('auth.')->group(function () {
        Route::post('/otp/send', [AuthController::class, 'requestOTP'])->name('otp.send');
        Route::post('/otp/verify', [AuthController::class, 'verifyOTP'])->name('otp.verify');
        Route::get('/refresh', [AuthController::class, 'refresh'])->name('refresh');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');    
    });
});
