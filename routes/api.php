<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Semua route di file ini otomatis berawalan /api

// ===== Publik =====
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ===== Wajib token (Authorization: Bearer <access_token>) =====
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // GET/POST /api/users, GET/PUT/PATCH/DELETE /api/users/{user}
    Route::apiResource('users', UserController::class);
});
