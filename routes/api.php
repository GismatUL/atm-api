<?php

use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\AuditTrailController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\WithdrawalController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IdempotencyMiddleware;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/accounts', [AccountController::class, 'index']);
    Route::get('/accounts/{id}', [AccountController::class, 'show']);

    Route::middleware(['throttle:withdraw', IdempotencyMiddleware::class])
        ->post('/withdraw', [WithdrawalController::class, 'withdraw']);

    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);

    Route::get('/audit-trails', [AuditTrailController::class, 'index']);
});
