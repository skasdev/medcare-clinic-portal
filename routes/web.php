<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookingController::class, 'index']);
Route::post('/book', [BookingController::class, 'store']);

Route::get('/admin', [BookingController::class, 'admin']);
Route::post('/admin/unlock', [BookingController::class, 'verifyPin']);
Route::post('/admin/lock', [BookingController::class, 'lockAdmin']);
Route::post('/admin/toggle-status', [BookingController::class, 'toggleStatus']);
Route::patch('/admin/bookings/{booking}', [BookingController::class, 'updateStatus']);

Route::post('/admin/services', [BookingController::class, 'storeService']);
Route::delete('/admin/services/{service}', [BookingController::class, 'destroyService']);

Route::post('/admin/doctors', [BookingController::class, 'storeDoctor']);
Route::delete('/admin/doctors/{doctor}', [BookingController::class, 'destroyDoctor']);