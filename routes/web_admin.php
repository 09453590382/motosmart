<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    LoginController,
    DashboardController,
    InventoryController,
    ProductController,
    POSController,
    SalesController,
    CustomerController,
    SettingsController,
    AnnouncementController,
    PromoController,
    OrderManagementController,
    ServicesManagementController,
    BookingController,
    MessagesController
};
use App\Http\Controllers\Auth\LogoutController;


Route::prefix('admin')->name('admin.')->group(function () {
    // Login & Logout
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login.form');
    Route::post('/', [LoginController::class, 'login'])->name('login');
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

    // Forgot & Reset Password
    Route::get('/forgot-password', [LoginController::class, 'showForgotPasswordForm'])->name('forgot-password.form');
    Route::post('/forgot-password', [LoginController::class, 'sendResetLink'])->name('forgot-password.send');
    Route::get('/reset-password/{token}', [LoginController::class, 'showResetPasswordForm'])->name('reset-password.form');
    Route::post('/reset-password', [LoginController::class, 'resetPassword'])->name('reset-password.update');
});


Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {

    // DASHBOARD
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');
    });

    // INVENTORY MANAGEMENT
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');
        Route::get('{id}/show', [InventoryController::class, 'show'])->name('show');
        Route::get('export-all', [InventoryController::class, 'exportAllPDF'])->name('export.all');
        Route::get('/{id}/pdf', [InventoryController::class, 'exportPDF'])->name('pdf');
        Route::post('/{id}/add-stock', [InventoryController::class, 'create'])->name('addStock');
        Route::post('/{id}/edit', [InventoryController::class, 'update'])->name('edit');
    });

    // PRODUCT MANAGEMENT
    Route::prefix('product')->name('product.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/store', [ProductController::class, 'store'])->name('store');
        Route::get('/{id}/show', [ProductController::class, 'show'])->name('show');
        Route::post('/{id}/status', [ProductController::class, 'status'])->name('status');
        Route::post('/{id}/discount', [ProductController::class, 'discount'])->name('discount');
    });

    // POS (Point of Sale)
    Route::prefix('pos')->name('pos.')->group(function () {
        Route::get('/', [POSController::class, 'index'])->name('index');
        Route::post('/cart/add/{product}', [POSController::class, 'addToCart'])->name('cart.add');
        Route::post('/cart/remove/{product}', [POSController::class, 'removeFromCart'])->name('cart.remove');
        Route::post('/checkout', [POSController::class, 'checkout'])->name('checkout');
    });

    // SALES
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/', [SalesController::class, 'index'])->name('index');
        Route::get('/{id}', [SalesController::class, 'show'])->name('show');
    });

    // CUSTOMERS
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/{id}/show', [CustomerController::class, 'show'])->name('show');
    });

    // ORDERS
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderManagementController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderManagementController::class, 'show'])->name('show');
        Route::post('/{order}/update', [OrderManagementController::class, 'updateStatus'])->name('update');
        Route::get('/{order}/pdf', [OrderManagementController::class, 'exportPdf'])->name('pdf');
    });

    // SERVICES
    Route::prefix('services')->name('services.')->group(function () {
        Route::get('/', [ServicesManagementController::class, 'index'])->name('index');
        Route::post('/create', [ServicesManagementController::class, 'store'])->name('store');
        Route::get('/{id}', [ServicesManagementController::class, 'show'])->name('show');
        Route::post('/{id}/update', [ServicesManagementController::class, 'update'])->name('update');
        Route::post('/{id}/status', [ServicesManagementController::class, 'toggleStatus'])->name('status');
    });

    // BOOKINGS
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [BookingController::class, 'index'])->name('index');
        Route::post('/{id}/status', [BookingController::class, 'updateStatus'])->name('update');
    });

    // ANNOUNCEMENTS
    Route::prefix('announcements')->name('announcements.')->group(function () {
        Route::get('/', [AnnouncementController::class, 'index'])->name('index');
        Route::get('/create', [AnnouncementController::class, 'form'])->name('form');
    });

    // PROMOS
    Route::prefix('promo')->name('promo.')->group(function () {
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('/store', [PromoController::class, 'store'])->name('store');
    });

    // MESSAGES
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/{user_id?}', [MessagesController::class, 'index'])->name('index');
        Route::post('/send/{user}', [MessagesController::class, 'send'])->name('send');
    });

    // SETTINGS
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::post('/{id}/order', [SettingsController::class, 'updateOrderSettings'])->name('order');
        Route::post('/{id}/store', [SettingsController::class, 'updateStoreDetails'])->name('store');
        Route::post('/{id}/admin', [SettingsController::class, 'updateAdminAccount'])->name('admin');
        Route::post('/{id}/password', [SettingsController::class, 'changePassword'])->name('password');
    });
});
