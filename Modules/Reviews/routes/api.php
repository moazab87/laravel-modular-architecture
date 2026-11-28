<?php

use Illuminate\Support\Facades\Route;
use Modules\Reviews\Http\ReviewController;

Route::middleware('api')->prefix('api/reviews')->name('reviews.')->group(function (): void {
    Route::get('/products/{product}/reviews', [ReviewController::class, 'index'])
        ->where('product', '[1-9][0-9]{0,17}')->name('index');
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])
        ->where('product', '[1-9][0-9]{0,17}')->name('store');
});
