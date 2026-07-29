<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EmployeeController;

// All routes inside here will automatically start with /api/v1
Route::prefix('v1')->group(function () {

    // Public Routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected Routes (Require valid Sanctum token)
    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // Employee CRUD routes. Only users with 'manage employees' permission can access these.
        Route::middleware('permission:manage employees')->group(function () {
            Route::apiResource('employees', EmployeeController::class);
        });

    });
});
