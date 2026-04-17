<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Products\ProductController;
use App\Http\Controllers\Api\V1\Orders\OrderController;
use App\Http\Controllers\Api\V1\Users\UserController;
use App\Http\Controllers\Api\V1\Roles\RoleController;
use App\Http\Controllers\Api\V1\Permissions\PermissionController;
use App\Http\Controllers\Api\V1\Payments\PaymentController;
use App\Http\Controllers\Api\V1\Coupons\CouponController;
use App\Http\Controllers\Api\V1\Sellers\SellerController;
use App\Http\Controllers\Api\V1\Reviews\ReviewController;
use App\Http\Controllers\Api\V1\Categories\CategoryController;
use App\Http\Controllers\Api\V1\Brands\BrandController;
use App\Http\Controllers\Api\V1\ProductVariants\VariantController;
use App\Http\Controllers\Api\V1\Cart\CartController;
use App\Http\Controllers\Api\V1\Customers\CustomerController;
use App\Http\Controllers\Api\V1\Wishlist\WishlistController;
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
    Route::apiResource('products', ProductController::class);

    // Orders Module
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/orders/my-orders', [OrderController::class, 'myOrders']);
        Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus']);
        Route::apiResource('orders', OrderController::class);
    });

    // Users Module
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/users/{user}/roles', [UserController::class, 'assignRoles']);
        Route::apiResource('users', UserController::class);
    });

    // Roles & Permissions Module
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('permissions', PermissionController::class)->only(['index', 'store', 'destroy']);
    });

    // Payments Module
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('payments', PaymentController::class);
    });

    // Coupons Module
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/coupons/apply', [CouponController::class, 'apply']);
        Route::apiResource('coupons', CouponController::class);
    });

    // Sellers Module
    Route::get('/sellers', [SellerController::class, 'index']);
    Route::get('/sellers/{seller}', [SellerController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('sellers', SellerController::class)->except(['index', 'show']);
    });

    // Reviews Module
    Route::get('/products/{product}/reviews', [ReviewController::class, 'index']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/products/{product}/reviews', [ReviewController::class, 'store']);
        Route::put('/reviews/{review}/approve', [ReviewController::class, 'approve']);
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);
    });

    // Categories Module
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
    });

    // Brands Module
    Route::get('/brands', [BrandController::class, 'index']);
    Route::get('/brands/{brand}', [BrandController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('brands', BrandController::class)->except(['index', 'show']);
    });

    // Product Variants Module
    Route::get('/products/{product}/variants', [VariantController::class, 'index']);
    Route::get('/products/{product}/variants/{variant}', [VariantController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('products.variants', VariantController::class)->except(['index', 'show']);
    });

    // Cart Module
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/add', [CartController::class, 'addItem']);
        Route::put('/items/{item}', [CartController::class, 'updateItem']);
        Route::delete('/items/{item}', [CartController::class, 'removeItem']);
        Route::delete('/clear', [CartController::class, 'clear']);
    });

    // Customers Module
    Route::middleware('auth:sanctum')->prefix('customer')->group(function () {
        Route::get('/profile', [CustomerController::class, 'profile']);
        Route::get('/addresses', [CustomerController::class, 'listAddresses']);
        Route::post('/addresses', [CustomerController::class, 'storeAddress']);
        Route::put('/addresses/{address}', [CustomerController::class, 'updateAddress']);
        Route::delete('/addresses/{address}', [CustomerController::class, 'deleteAddress']);
    });

    // Wishlist Module
    Route::middleware('auth:sanctum')->prefix('wishlist')->group(function () {
        Route::get('/', [WishlistController::class, 'index']);
        Route::post('/add', [WishlistController::class, 'add']);
        Route::delete('/{productId}', [WishlistController::class, 'remove']);
    });
});
