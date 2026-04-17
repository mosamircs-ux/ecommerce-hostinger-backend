<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Auth Routes
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/me', [AuthController::class, 'me']);
        });
    });

    // Products Module
    Route::apiResource('products', \App\Http\Controllers\Api\V1\Products\ProductController::class);

    // Orders Module
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/orders/my-orders', [\App\Http\Controllers\Api\V1\Orders\OrderController::class, 'myOrders']);
        Route::post('/orders/{order}/status', [\App\Http\Controllers\Api\V1\Orders\OrderController::class, 'updateStatus']);
        Route::apiResource('orders', \App\Http\Controllers\Api\V1\Orders\OrderController::class);
    });
});
