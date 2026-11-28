<?php

use Illuminate\Support\Facades\Route;
use Modules\Catalog\Http\ProductController;

Route::middleware('api')->prefix('api/catalog')->name('catalog.')->group(function (): void {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
});
