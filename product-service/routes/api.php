<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

// Category routes
Route::apiResource('/categories', CategoryController::class);

// Product routes
Route::apiResource('/products', ProductController::class);

// Stock internal endpoints
Route::post('/products/validate-stock', [ProductController::class, 'validateAndReduceStock']);
