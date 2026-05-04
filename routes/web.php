<?php

use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\AuthPageController;
use App\Http\Controllers\ProductPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductPageController::class, 'index'])->name('products.index');
Route::get('/product/{product}', [ProductPageController::class, 'show'])
    ->whereNumber('product')
    ->name('products.show');

Route::get('/login', [AuthPageController::class, 'showLogin'])->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/products', [ProductAdminController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductAdminController::class, 'create'])->name('products.create');
    Route::get('/products/{product}/edit', [ProductAdminController::class, 'edit'])->name('products.edit');
});
