<?php

use App\Http\Controllers\Vendor\Auth\AuthController;
use App\Http\Controllers\Vendor\Auth\RegisterController;
use App\Http\Controllers\Vendor\DashboardController;
use App\Http\Controllers\Vendor\FoodAddonCategoryController;
use App\Http\Controllers\Vendor\FoodAddonController;
use App\Http\Controllers\Vendor\FoodItemController;
use App\Http\Controllers\Vendor\OrderController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Controllers\Vendor\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'index'])->name('vendor.login');
Route::post('/login', [AuthController::class, 'login'])->name('vendor.login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('vendor.logout');

// Registration routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('vendor.register');
Route::post('/register/send-otp', [RegisterController::class, 'sendOtp'])->name('vendor.register.send_otp');
Route::post('/register/verify-otp', [RegisterController::class, 'verifyOtp'])->name('vendor.register.verify_otp');
Route::post('/register/submit', [RegisterController::class, 'register'])->name('vendor.register.submit');

Route::middleware('vendor')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('vendor.dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('vendor.profile');
    Route::post('/profile/update', [DashboardController::class, 'updateProfile'])->name('vendor.profile.update');
    Route::get('/change-password', [DashboardController::class, 'changePassword'])->name('vendor.change-password');
    Route::post('/change-password', [DashboardController::class, 'updatePassword'])->name('vendor.update-password');
    // Notifications routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('vendor.notifications.index');
    Route::post('/notifications/mark-read/{id}', [NotificationController::class, 'markAsRead'])->name('vendor.notifications.mark-read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('vendor.notifications.mark-all-read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('vendor.notifications.destroy');

    Route::resource('products', ProductController::class);
    Route::get('/get-subcategories/{id}', [ProductController::class, 'getSubcategories'])->name('vendor.get-subcategories');
    Route::get('/orders', [OrderController::class, 'index'])->name('vendor.orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('vendor.orders.show');
    Route::get('/complete-orders', [OrderController::class, 'completeOrders'])->name('vendor.orders.complete');
    Route::post('/orders/assign/{id}', [OrderController::class, 'assignDriver'])->name('vendor.orders.assign');
    Route::post('/orders/status/{id}', [OrderController::class, 'updateStatus'])->name('vendor.orders.status.update');


    Route::resource('food-items', FoodItemController::class);
    Route::resource('addon-categories', FoodAddonCategoryController::class);
    Route::resource('addons', FoodAddonController::class)->except('show');
    Route::delete('addons/image/{id}/delete', [FoodAddonController::class, 'deleteImage'])->name('addons.image.delete');

    // Wallet routes
    Route::get('/wallet', [\App\Http\Controllers\Vendor\WalletController::class, 'index'])->name('vendor.wallet.index');
    Route::post('/wallet/claim', [\App\Http\Controllers\Vendor\WalletController::class, 'requestPayout'])->name('vendor.wallet.claim');
});
