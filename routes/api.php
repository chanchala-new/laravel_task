<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SellerController;
use App\Http\Controllers\Api\SellerAuthController;
use App\Http\Controllers\Api\ProductController;


Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/seller/register', [SellerController::class, 'register']);
Route::post('/seller/login', [SellerAuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
});
