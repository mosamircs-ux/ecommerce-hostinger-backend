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

    // Users Module
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/users/{user}/roles', [\App\Http\Controllers\Api\V1\Users\UserController::class, 'assignRoles']);
        Route::apiResource('users', \App\Http\Controllers\Api\V1\Users\UserController::class);
    });

    // Roles & Permissions Module
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('roles', \App\Http\Controllers\Api\V1\Roles\RoleController::class);
        Route::apiResource('permissions', \App\Http\Controllers\Api\V1\Permissions\PermissionController::class)->only(['index', 'store', 'destroy']);
    });

    // Payments Module
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('payments', \App\Http\Controllers\Api\V1\Payments\PaymentController::class);
    });

    // Cart Module
    Route::prefix('cart')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\V1\Carts\CartController::class, 'index']);
        Route::post('/add', [\App\Http\Controllers\Api\V1\Carts\CartController::class, 'store']);
        Route::put('/{itemId}', [\App\Http\Controllers\Api\V1\Carts\CartController::class, 'update']);
        Route::delete('/{itemId}', [\App\Http\Controllers\Api\V1\Carts\CartController::class, 'destroy']);
        Route::delete('/', [\App\Http\Controllers\Api\V1\Carts\CartController::class, 'clear']);
    });

    // Coupons Module
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/coupons/apply', [\App\Http\Controllers\Api\V1\Coupons\CouponController::class, 'apply']);
        Route::apiResource('coupons', \App\Http\Controllers\Api\V1\Coupons\CouponController::class);
    });
});
