<?php

use App\Http\Controllers\Admins\AdminController;
use App\Http\Controllers\Branches\BranchController;
use App\Http\Controllers\Categories\CategoryController;
use App\Http\Controllers\Orders\OrderController;
use App\Http\Controllers\Products\ProductController;
use App\Http\Controllers\Users\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1/dashboard')->group(function () {
    // ||==================================================================||
    // ||========================== Users Routes ==========================||
    // ||==================================================================||
    Route::resource('users', UserController::class);

    // ||==================================================================||
    // ||========================== Categories Routes =====================||
    // ||==================================================================||
    Route::resource('categories', CategoryController::class);

    // ||==================================================================||
    // ||========================== Admins Routes ==========================||
    // ||==================================================================||
    Route::resource('admins', AdminController::class);

    // ||==================================================================||
    // ||========================== Branches Routes =======================||
    // ||==================================================================||
    Route::resource('branches', BranchController::class);

    // ||==================================================================||
    // ||========================== Products Routes =======================||
    // ||==================================================================||
    Route::resource('products', ProductController::class);

    // ||==================================================================||
    // ||========================== Orders Routes =========================||
    // ||==================================================================||
    Route::resource('orders', OrderController::class);


});
