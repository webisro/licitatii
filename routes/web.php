<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LicitatieController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');
Route::get('/api/user', [AuthController::class, 'user'])->middleware('auth');

Route::middleware('auth')->prefix('api')->group(function() {
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::get('/licitatii/dashboard-stats', [LicitatieController::class, 'dashboardStats']);
    Route::apiResource('licitatii', LicitatieController::class);
});

Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');
