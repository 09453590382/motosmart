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
    MessagesController,
    
};
use App\Http\Controllers\Auth\LogoutController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login.form');
    Route::post('/', [LoginController::class, 'login'])->name('login');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Forgot password
    Route::get('/forgot-password', [LoginController::class, 'showForgotPasswordForm'])->name('forgot-password.form');
    Route::post('/forgot-password', [LoginController::class, 'sendResetLink'])->name('forgot-password.send');

    // Reset password
    Route::get('/reset-password/{token}', [LoginController::class, 'showResetPasswordForm'])->name('reset-password.form');
    Route::post('/reset-password', [LoginController::class, 'resetPassword'])->name('reset-password.update');
});

// Protected admin routes
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Inventory
    Route::resource('inventory', InventoryController::class);
    Route::get('/export/all', [InventoryController::class, 'exportAll'])->name('inventory.export.all');
    Route::get('/{id}/pdf', [InventoryController::class, 'exportPDF'])->name('inventory.pdf');
    Route::post('/{inventory}/add-stock', [InventoryController::class, 'create'])->name('inventory.addStock');


    // Products
    Route::resource('product', ProductController::class);
    Route::post('product/{id}/status', [ProductController::class, 'status'])->name('product.status');
    Route::post('/{id}/discount', [ProductController::class, 'discount'])->name('product.discount');

    // POS
    Route::prefix('pos')->group(function(){
        Route::get('/', [POSController::class, 'index'])->name('index');
        Route::post('/cart/add/{product}', [POSController::class, 'addToCart'])->name('cart.add');
        Route::post('/cart/remove/{product}', [POSController::class, 'removeFromCart'])->name('cart.remove');
        Route::post('/checkout', [POSController::class, 'checkout'])->name('checkout');
    });

    // Sales
    Route::resource('sales', SalesController::class)->only(['index','show']);

    // Customers
    Route::resource('customer', CustomerController::class)->only(['index','show']);

    // Orders
    Route::resource('order-management', OrderManagementController::class)->except(['edit','destroy']);

    // Services
    Route::resource('service-management', ServicesManagementController::class);
    Route::resource('service-booking', BookingController::class)->only(['index','update']);

    // Announcements & Promo
    Route::resource('announcement', AnnouncementController::class)->only(['index','create','store']);
    Route::resource('promo', PromoController::class)->only(['index','create','store']);

    // Messages
    Route::prefix('messages')->group(function(){
        Route::get('/{user_id?}', [MessagesController::class, 'index'])->name('messages.index');
        Route::post('/send/{user}', [MessagesController::class, 'send'])->name('messages.send');
    });

    // Settings
    Route::prefix('settings')->group(function(){
        Route::get('/', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/{id}/order-settings', [SettingsController::class, 'updateOrderSettings'])->name('settings.order');
        Route::post('/{id}/store-settings', [SettingsController::class, 'updateStoreDetails'])->name('settings.store');
        Route::post('/{id}/admin-settings', [SettingsController::class, 'updateAdminAccount'])->name('settings.admin');
        Route::post('/{id}/password', [SettingsController::class, 'changePassword'])->name('settings.password');
    });
});
