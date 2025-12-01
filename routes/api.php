<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\EmergencyServiceController;
use App\Http\Controllers\API\EmergencyCallController;
use App\Http\Controllers\API\BookmarkController;
use App\Http\Controllers\API\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Emergency services routes
    Route::apiResource('emergency-services', EmergencyServiceController::class);
    Route::get('/emergency-services/nearby', [EmergencyServiceController::class, 'nearby']);

    // Emergency calls routes
    Route::apiResource('emergency-calls', EmergencyCallController::class);

    // Bookmarks routes
    Route::apiResource('bookmarks', BookmarkController::class);

    // Admin routes (protected by admin middleware - to be added)
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/reports', [AdminController::class, 'reports']);
        Route::get('/users', [AdminController::class, 'users']);
        Route::apiResource('emergency-services', EmergencyServiceController::class)->names([
            'index' => 'admin.emergency-services.index',
            'store' => 'admin.emergency-services.store',
            'show' => 'admin.emergency-services.show',
            'update' => 'admin.emergency-services.update',
            'destroy' => 'admin.emergency-services.destroy',
        ]);
    });
});
