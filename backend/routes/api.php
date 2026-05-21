<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


// ── Routes publiques ──────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ── Route de test (optionnel) ──────────────────────────
Route::get('/test', function () {
    return response()->json(['message' => '✓ API working', 'timestamp' => now()]);
});

// ── Routes protégées par Sanctum ──────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('tasks', TaskController::class);
});

