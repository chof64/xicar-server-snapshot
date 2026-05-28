<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\MiddlewareTestController;
use Illuminate\Http\Request;

Route::get('/login', [LoginController::class, 'login'])->name('login');

Route::middleware('firebase.auth')->group(function () {
    Route::get('/auth-test', [MiddlewareTestController::class, 'authIndex'])->name('test.auth.index');
    Route::get('dashboard', [LoginController::class, 'dashboard'])->name('dashboard');
    
    Route::middleware('role:driver')->group(function () {
        Route::get('/driver/driver-test', [MiddlewareTestController::class, 'driverIndex'])->name('test.driver.index');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/admin-test', [MiddlewareTestController::class, 'adminIndex'])->name('test.admin.index');
    });

    Route::middleware('role:customer')->group(function () {
        Route::get('/customer/customer-test', [MiddlewareTestController::class, 'customerIndex'])->name('test.customer.index');
    });
});

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::inertia('dashboard', 'Dashboard')->name('dashboard');
// });

// require __DIR__.'/settings.php';
