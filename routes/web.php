<?php

use App\Http\Controllers\BookingsController;
use App\Http\Controllers\DriverRegistrationsController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'login'])->name('login');
Route::get('/admin/dashboard', [LoginController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/bookings', [BookingsController::class, 'index'])->name('admin.bookings.index');
Route::get('/admin/driver/registration', [DriverRegistrationsController::class, 'index'])->name('admin.driver.registration.index');
Route::get('/admin/driver/registration/{uid}', [DriverRegistrationsController::class, 'show'])->name('admin.driver.registration.show');
Route::patch('/admin/driver/registration/{uid}/status', [DriverRegistrationsController::class, 'updateStatus'])->name('admin.driver.registration.update-status');
Route::get('/admin/driver/registration/attachment/{id}', [DriverRegistrationsController::class, 'viewAttachment'])->name('admin.driver.registration.attachment');
Route::patch('/admin/driver/registration/{uid}/update-details', [DriverRegistrationsController::class, 'updateDetails'])->name('admin.driver.registration.update-details');
Route::post('/admin/driver/registration/{uid}/suspend', [DriverRegistrationsController::class, 'suspend'])->name('admin.driver.registration.suspend');
Route::post('/admin/driver/registration/{uid}/unsuspend', [DriverRegistrationsController::class, 'unsuspend'])->name('admin.driver.registration.unsuspend');
Route::post('/admin/driver/registration/{uid}/appeal/resolve', [DriverRegistrationsController::class, 'resolveAppeal'])->name('admin.driver.registration.appeal.resolve');
Route::get('/admin/reports', [DriverRegistrationsController::class, 'reportsIndex'])->name('admin.reports.index');
Route::get('/admin/driver/tracking', [DriverRegistrationsController::class, 'tracking'])->name('admin.driver.tracking');
Route::get('/admin/driver/tracking/data', [DriverRegistrationsController::class, 'trackingData'])->name('admin.driver.tracking.data');
