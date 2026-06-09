<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/products/{id}', [ProductController::class, 'show']);

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::get('/cart/checkout', [CartController::class, 'checkoutForm']);
    Route::post('/cart/checkout', [CartController::class, 'checkout']);
    Route::delete('/cart/delete/{id}', [CartController::class, 'delete']);

    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
});

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/create', [ProductController::class, 'create']);
    Route::post('/products/create', [ProductController::class, 'store']);
    Route::get('/products/edit/{id}', [ProductController::class, 'edit']);
    Route::put('/products/edit/{id}', [ProductController::class, 'update']);
    Route::get('/products/restock/{id}', [ProductController::class, 'restockForm']);
    Route::post('/products/restock/{id}', [ProductController::class, 'restock']);
    Route::delete('/products/delete/{id}', [ProductController::class, 'delete']);

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/create', [CategoryController::class, 'create']);
    Route::post('/categories/create', [CategoryController::class, 'store']);
    Route::get('/categories/edit/{id}', [CategoryController::class, 'edit']);
    Route::put('/categories/edit/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/delete/{id}', [CategoryController::class, 'delete']);

    Route::get('/orders', [OrderController::class, 'adminIndex']);
    Route::get('/orders/create', [OrderController::class, 'adminCreate']);
    Route::post('/orders/create', [OrderController::class, 'adminStore']);
    Route::get('/orders/edit/{id}', [OrderController::class, 'adminEdit']);
    Route::put('/orders/edit/{id}', [OrderController::class, 'adminUpdate']);
    Route::delete('/orders/delete/{id}', [OrderController::class, 'adminDelete']);

    Route::get('/order-items', [OrderItemController::class, 'index']);
    Route::get('/order-items/create', [OrderItemController::class, 'create']);
    Route::post('/order-items/create', [OrderItemController::class, 'store']);
    Route::get('/order-items/edit/{id}', [OrderItemController::class, 'edit']);
    Route::put('/order-items/edit/{id}', [OrderItemController::class, 'update']);
    Route::delete('/order-items/delete/{id}', [OrderItemController::class, 'delete']);

    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/edit/{id}', [UserController::class, 'edit']);
    Route::put('/users/edit/{id}', [UserController::class, 'update']);
    Route::delete('/users/delete/{id}', [UserController::class, 'delete']);

    Route::get('/cart-items', [CartController::class, 'adminIndex']);
    Route::get('/cart-items/create', [CartController::class, 'adminCreate']);
    Route::post('/cart-items/create', [CartController::class, 'adminStore']);
    Route::get('/cart-items/edit/{id}', [CartController::class, 'adminEdit']);
    Route::put('/cart-items/edit/{id}', [CartController::class, 'adminUpdate']);
    Route::delete('/cart-items/delete/{id}', [CartController::class, 'adminDelete']);

    Route::get('/category-product', [CategoryProductController::class, 'index']);
    Route::get('/category-product/create', [CategoryProductController::class, 'create']);
    Route::post('/category-product/create', [CategoryProductController::class, 'store']);
    Route::delete('/category-product/delete/{id}', [CategoryProductController::class, 'delete']);
});
