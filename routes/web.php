<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LicitatieController;

// Old auth routes removed to avoid conflict with Filament

Route::middleware('auth')->prefix('api')->group(function() {
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::get('/licitatii/dashboard-stats', [LicitatieController::class, 'dashboardStats']);
    Route::apiResource('licitatii', LicitatieController::class);
});

// Filament handles the root route now
