<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\Dashboardontroller;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\Productontroller;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Loader\Configurator\Routes;

Route::prefix('/admin')->middleware(['auth', 'isAdmin'::class])->group(function () {

    Route::get('/dashboard', [Dashboardontroller::class, 'index'])->name('admin.dashboard');

    // Categories Routes
    Route::resource('categories', CategoryController::class);
    Route::get('categories/{id}/delete', [CategoryController::class, 'destroy'])->name('categories.delete');

    // Brands Routes
    Route::resource('brands', BrandController::class);
    Route::get('brands/{id}/delete', [BrandController::class, 'destroy'])->name('brands.delete');

    // Products Routes
    Route::resource('products', Productontroller::class);
    Route::get('products/{id}/delete', [Productontroller::class, 'destroy'])->name('products.delete');

    Route::get('products/{id}/images', [ProductImageController::class, 'index']);
    Route::get('products/{id}/images/create', [ProductImageController::class, 'create']);
    Route::post('products/{id}/images', [ProductImageController::class, 'store']);
    Route::get('products/{id}/images/{image_id}/delete', [ProductImageController::class, 'destroy']);
});
