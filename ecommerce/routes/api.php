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


    // Coupons Module
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/coupons/apply', [\App\Http\Controllers\Api\V1\Coupons\CouponController::class, 'apply']);
        Route::apiResource('coupons', \App\Http\Controllers\Api\V1\Coupons\CouponController::class);
    });

    // Sellers Module
    Route::get('/sellers', [\App\Http\Controllers\Api\V1\Sellers\SellerController::class, 'index']);
    Route::get('/sellers/{seller}', [\App\Http\Controllers\Api\V1\Sellers\SellerController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('sellers', \App\Http\Controllers\Api\V1\Sellers\SellerController::class)->except(['index', 'show']);
    });

    // Reviews Module
    Route::get('/products/{product}/reviews', [\App\Http\Controllers\Api\V1\Reviews\ReviewController::class, 'index']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/products/{product}/reviews', [\App\Http\Controllers\Api\V1\Reviews\ReviewController::class, 'store']);
        Route::put('/reviews/{review}/approve', [\App\Http\Controllers\Api\V1\Reviews\ReviewController::class, 'approve']);
        Route::delete('/reviews/{review}', [\App\Http\Controllers\Api\V1\Reviews\ReviewController::class, 'destroy']);
    });

    // Categories Module
    Route::get('/categories', [\App\Http\Controllers\Api\V1\Categories\CategoryController::class, 'index']);
    Route::get('/categories/{category}', [\App\Http\Controllers\Api\V1\Categories\CategoryController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('categories', \App\Http\Controllers\Api\V1\Categories\CategoryController::class)->except(['index', 'show']);
    });

    // Brands Module
    Route::get('/brands', [\App\Http\Controllers\Api\V1\Brands\BrandController::class, 'index']);
    Route::get('/brands/{brand}', [\App\Http\Controllers\Api\V1\Brands\BrandController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('brands', \App\Http\Controllers\Api\V1\Brands\BrandController::class)->except(['index', 'show']);
    });

    // Product Variants Module
    Route::get('/products/{product}/variants', [\App\Http\Controllers\Api\V1\ProductVariants\VariantController::class, 'index']);
    Route::get('/products/{product}/variants/{variant}', [\App\Http\Controllers\Api\V1\ProductVariants\VariantController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('products.variants', \App\Http\Controllers\Api\V1\ProductVariants\VariantController::class)->except(['index', 'show']);
    });

    // Cart Module
    Route::prefix('cart')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\V1\Cart\CartController::class, 'index']);
        Route::post('/add', [\App\Http\Controllers\Api\V1\Cart\CartController::class, 'addItem']);
        Route::put('/items/{item}', [\App\Http\Controllers\Api\V1\Cart\CartController::class, 'updateItem']);
        Route::delete('/items/{item}', [\App\Http\Controllers\Api\V1\Cart\CartController::class, 'removeItem']);
        Route::delete('/clear', [\App\Http\Controllers\Api\V1\Cart\CartController::class, 'clear']);
    });

    // Customers Module
    Route::middleware('auth:sanctum')->prefix('customer')->group(function () {
        Route::get('/profile', [\App\Http\Controllers\Api\V1\Customers\CustomerController::class, 'profile']);
        Route::get('/addresses', [\App\Http\Controllers\Api\V1\Customers\CustomerController::class, 'listAddresses']);
        Route::post('/addresses', [\App\Http\Controllers\Api\V1\Customers\CustomerController::class, 'storeAddress']);
        Route::put('/addresses/{address}', [\App\Http\Controllers\Api\V1\Customers\CustomerController::class, 'updateAddress']);
        Route::delete('/addresses/{address}', [\App\Http\Controllers\Api\V1\Customers\CustomerController::class, 'deleteAddress']);
    });

    // Wishlist Module
    Route::middleware('auth:sanctum')->prefix('wishlist')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\V1\Wishlist\WishlistController::class, 'index']);
        Route::post('/add', [\App\Http\Controllers\Api\V1\Wishlist\WishlistController::class, 'add']);
        Route::delete('/{productId}', [\App\Http\Controllers\Api\V1\Wishlist\WishlistController::class, 'remove']);
    });
});
