<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Freelancer routes
    Route::middleware('role:'.User::ROLE_FREELANCER)->group(function () {
        Route::get('/works', [WorkController::class, 'listPublished']);
        Route::post('/works/{work_id}/apply', [WorkController::class, 'apply']);
    });

    // Employer routes
    Route::middleware('role:'.User::ROLE_EMPLOYER)->group(function () {
        Route::post('/works', [WorkController::class, 'create']);
        Route::get('/works/{work_id}/applications', [WorkController::class, 'listApplications']);
    });
});
