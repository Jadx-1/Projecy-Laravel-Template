<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get('/api/products', [ProductController::class, 'apiData'])->name('products.api');
Route::resource('products', ProductController::class)->except(['show']);
Route::resource('member', MemberController::class)->except(['show'])->parameters(['member' => 'member']);
Route::resource('categories', CategoryController::class)->except(['show']);
Route::resource('users', UserController::class)->except(['show']);
