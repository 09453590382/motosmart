<?php

use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [\App\Http\Controllers\Shop\ShopController::class, 'index'])->name('shop.home');

// Auth
require __DIR__.'/web_auth.php';

// Shop routes
require __DIR__.'/web_shop.php';

// Admin routes
require __DIR__.'/web_admin.php';
