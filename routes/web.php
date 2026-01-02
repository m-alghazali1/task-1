<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/products', [ProductController::class,'index']);
Route::get('/products/{id}', [ProductController::class,'show']);
Route::get('/products/category/{id}', [ProductController::class,'productsCategory']);

Route::get('/cart', [CartController::class,'index']);
Route::post('/cart/{product_id}', [CartController::class,'store']);
Route::put('/cart/{cart_id}', [CartController::class,'update']);
Route::delete('/cart/{cart_id}', [CartController::class,'destroy']);


