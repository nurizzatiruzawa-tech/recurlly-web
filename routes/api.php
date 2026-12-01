<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/test-connection', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'Recurlly API connected successfully!',
        'timestamp' => now()->toIso8601String(),
    ]);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Subscriptions API (Works with Axios from web frontend with stateful Sanctum session, and mobile app with Sanctum token)
Route::get('/subscriptions', [SubscriptionController::class, 'index']);
Route::post('/subscriptions', [SubscriptionController::class, 'store']);
Route::get('/subscriptions-stats', [SubscriptionController::class, 'stats']);
Route::get('/subscriptions/{subscription}', [SubscriptionController::class, 'show']);
Route::match(['put', 'patch'], '/subscriptions/{subscription}', [SubscriptionController::class, 'update']);
Route::post('/subscriptions/{subscription}/toggle', [SubscriptionController::class, 'toggleActive']);
Route::delete('/subscriptions/{subscription}', [SubscriptionController::class, 'destroy']);

// Sanctum authenticated user & logout endpoints
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
});
