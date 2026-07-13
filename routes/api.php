<?php

use App\Http\Controllers\CustomerAccountController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DriverAccountController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\Account\ForgotPasswordController;
use App\Http\Controllers\Account\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware(['firebase.auth', 'maintenance'])->group(function () {
    Route::post('/driver/verify-login', [DriverAccountController::class, 'verifyLogin'])->name('driver.verifyLogin');
    Route::post('/driver/create-profile', [DriverAccountController::class, 'createProfile'])->name('driver.createProfile');
    Route::get('/driver/get-profile-card', [DriverAccountController::class, 'getProfileCard'])->name('driver.getProfileCard');

    
    Route::get('/driver/get-user-info', [DriverAccountController::class, 'getUserInfo'])->name('driver.getUserInfo');
    Route::get('/driver/suspension-status', [DriverAccountController::class, 'getSuspensionStatus'])->name('driver.suspensionStatus');

    Route::get('/driver/get-profile-picture', [DriverAccountController::class, 'getProfilePicture'])->name('driver.getProfilePicture');
    Route::get('/driver/get-driver-license', [DriverAccountController::class, 'getDriverLicense'])->name('driver.getDriverLicense');
    Route::get('/driver/get-license-plate', [DriverAccountController::class, 'getLicensePlate'])->name('driver.getLicensePlate');
    Route::get('/driver/get-vehicle-photo', [DriverAccountController::class, 'getVehiclePhoto'])->name('driver.getVehiclePhoto');
    Route::get('/driver/get-ltfrb-franchise', [DriverAccountController::class, 'getLtfrbFranchise'])->name('driver.getLtfrbFranchise');
    Route::get('/driver/get-orcr', [DriverAccountController::class, 'getorcr'])->name('driver.getOrcr');
    
    Route::middleware('role:driver')->group(function () {
        // ── Routes accessible even while suspended ────────────────────────────
        Route::post('/driver/appeal', [DriverAccountController::class, 'submitAppeal'])->name('driver.appeal');

        Route::get('/driver/bookings/get-history', [DriverController::class, 'getBookingHistory'])->name('driver.getBookingHistory');

        // ── Operational routes — blocked when suspended ───────────────────────
        Route::middleware('driver.active')->group(function () {
            Route::post('/driver/go-online', [DriverController::class, 'goOnline'])->name('driver.goOnline');
            Route::post('/driver/go-offline', [DriverController::class, 'goOffline'])->name('driver.goOffline');
            Route::post('/driver/update-location', [DriverController::class, 'updateLocation'])->name('driver.updateLocation');

            Route::post('/driver/bookings/{bookingID}/accept', [DriverController::class, 'acceptBooking'])->name('driver.acceptBooking');
            Route::post('/driver/bookings/{bookingID}/decline', [DriverController::class, 'declineBooking'])->name('driver.declineBooking');
            Route::post('/driver/arrived', [DriverController::class, 'driverArrived'])->name('driver.arrived');
            Route::post('/driver/bookings/start-trip', [DriverController::class, 'startTrip'])->name('driver.startTrip');
            Route::post('/driver/bookings/arrived-destination', [DriverController::class, 'arrivedDestination'])->name('driver.arrivedDestination');
            Route::post('/driver/bookings/end-trip', [DriverController::class, 'endTrip'])->name('driver.endTrip');
            Route::post('/driver/bookings/cancel-trip', [DriverController::class, 'cancelTrip'])->name('driver.cancelTrip');
            Route::post('/driver/bookings/send-message', [DriverController::class, 'sendMessage'])->name('driver.sendMessage');
        });
    });

    Route::middleware('role:customer')->group(function () {
        Route::get('/customer/get-user-info', [CustomerAccountController::class, 'getUserInfo'])->name('customer.getUserInfo');
        Route::post('/customer/update-profile', [CustomerAccountController::class, 'updateCustomerProfile'])->name('customer.updateProfile');
        Route::post('/customer/verify-login', [CustomerAccountController::class, 'verifyLogin'])->name('customer.verifyLogin');

        Route::post('/customer/create-booking', [CustomerController::class, 'createBooking'])->name('customer.createBooking');
        Route::post('/customer/cancel-booking', [CustomerController::class, 'cancelBooking'])->name('customer.cancelBooking');
        Route::post('/customer/cancel-trip', [CustomerController::class, 'cancelTrip'])->name('customer.cancelTrip');
        Route::get('/customer/bookings/get-history', [CustomerController::class, 'getBookingHistory'])->name('customer.getHistory');
        Route::post('/customer/bookings/send-message', [CustomerController::class, 'sendMessage'])->name('customer.sendMessage');
        Route::post('/customer/bookings/submit-report', [CustomerController::class, 'submitBookingReport'])->name('customer.submitBookingReport');
        Route::post('/customer/bookings/{bookingID}/submit-rating', [CustomerController::class, 'submitBookingRating'])->name('customer.submitBookingRating');
    });

});

Route::middleware('maintenance')->group(function () {
    Route::get('/driver/{driverID}/get-public-profile-picture', [DriverAccountController::class, 'getPublicProfilePicture'])->name('driver.profile-picture.signed');

    Route::post('/create-user-account', [CustomerAccountController::class, 'createUserAccount'])->name('createUserAccount');
    Route::post('/create-driver-account', [DriverAccountController::class, 'createDriverAccount'])->name('createDriverAccount');

    Route::post('/otp/send', [AuthController::class, 'requestOTP'])->name('requestOTP');
    Route::post('/otp/verify', [AuthController::class, 'verifyOTP'])->name('verifyOTP');
    
    Route::post('/forgot-password/otp/send', [ForgotPasswordController::class, 'sendOTP'])->name('forgotPassword.otp.send');
    Route::post('/forgot-password/otp/verify', [ForgotPasswordController::class, 'verifyOTP'])->name('forgotPassword.otp.verify');
    Route::post('/forgot-password/change-password', [ForgotPasswordController::class, 'changePassword'])->name('forgotPassword.changePassword');
});
