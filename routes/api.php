<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/products/category/{id}', [ProductController::class,'productsCategory']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

Route::get('/cart', [CartController::class,'index']);
Route::post('/cart/{product_id}', [CartController::class,'store']);
Route::put('/cart/{cart_id}', [CartController::class,'update']);
Route::delete('/cart/{cart_id}', [CartController::class,'destroy']);
