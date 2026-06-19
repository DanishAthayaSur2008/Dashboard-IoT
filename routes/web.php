<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\ServoController;
use App\Http\Controllers\LCDController;

/* ============================================
   GUEST ROUTES (belum login)
============================================ */
Route::middleware('guest')->group(function () {

    Route::get('/', [AuthController::class, 'showLogin'])
        ->name('home');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});


/* ============================================
   AUTHENTICATED ROUTES (sudah login)
============================================ */
Route::middleware('auth')->group(function () {

    // Dashboard (semua role)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/dashboard/realtime', [DashboardController::class, 'realtimeData']);
    Route::post('/servo/send', [ServoController::class, 'send']);
    Route::post('/lcd/send', [LCDController::class, 'send']);

    // Sensor → SEMUA authenticated user (admin & user)
    Route::resource('sensor', SensorController::class);

    // Device → HANYA admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('device', DeviceController::class);
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
