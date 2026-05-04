<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::get('/products', [ProductController::class, 'index'])->name('api.products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])
    ->whereNumber('product')
    ->name('api.products.show');

Route::get('/categories', [CategoryController::class, 'index'])->name('api.categories.index');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    Route::post('/products', [ProductController::class, 'store'])->name('api.products.store');
    Route::match(['put', 'patch'], '/products/{product}', [ProductController::class, 'update'])
        ->whereNumber('product')
        ->name('api.products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->whereNumber('product')
        ->name('api.products.destroy');
});
