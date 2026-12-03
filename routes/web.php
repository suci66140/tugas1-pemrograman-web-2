<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CosmeticItemController;

Route::get('/', function () {
    return redirect()->route('cosmetic-items.index');
});

Route::resource('products', ProductController::class);
Route::resource('brands', BrandController::class);
Route::resource('cosmetic-items', CosmeticItemController::class);