<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\CosmeticItemController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('cosmetic-items.index');
});

Route::resource('products', ProductController::class);
Route::resource('brands', BrandController::class);
Route::resource('cosmetic-items', CosmeticItemController::class);