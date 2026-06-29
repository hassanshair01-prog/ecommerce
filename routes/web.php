<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| GUEST ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/register', fn () => view('auth.register'))->name('register');
    Route::get('/login', fn () => view('auth.login'))->name('login');

    Route::post('/register/store', [AuthController::class, 'register'])->name('post.register');
    Route::post('/login/store', [AuthController::class, 'login'])->name('post.login');
});

/*
|--------------------------------------------------------------------------
| AUTH USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');

    Route::get('/products', [ProductController::class, 'products'])->name('products.index');

    Route::get('/category/{id}', [ProductController::class, 'categoryProducts'])->name('category.products');

    Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

    Route::get('/checkout/{id}', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/store', [CheckoutController::class, 'placeOrder'])->name('checkout.store');

    Route::get('/order/{id}', [OrderController::class, 'show'])->name('order.show');
    Route::get('/invoice/{id}', [OrderController::class, 'invoice'])->name('invoice');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (FULL FIXED CRUD)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // PRODUCTS
        Route::get('/products', [AdminController::class, 'products'])
            ->name('products');

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');

        Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{id}', [ProductController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{id}', [ProductController::class, 'destroy'])
            ->name('products.delete');

        // CATEGORIES
        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories');

        Route::post('/categories/store', [CategoryController::class, 'store'])
            ->name('categories.store');

        // ORDERS
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders');

        Route::post('/orders/status/{id}', [OrderController::class, 'updateStatus'])
            ->name('orders.status');
    });