<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PeminjamanController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API SIPINJAM Backend is running',
        'timestamp' => now()->toIso8601String(),
    ]);
});

Route::middleware('web')->group(function () {
    Route::get('/csrf-token', [AuthController::class, 'csrfToken'])->name('api.csrf-token');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('api.login');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:web')->name('api.logout');

    Route::middleware('auth:web')->group(function () {
        Route::get('/profile', [ProfileController::class, 'show'])->name('api.profile.show');
        Route::put('/profile', [ProfileController::class, 'update'])->name('api.profile.update');
        Route::apiResource('peminjaman', PeminjamanController::class);
    });
});
