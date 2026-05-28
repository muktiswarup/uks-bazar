<?php

use App\Http\Controllers\Driver\Auth\AuthController;
use App\Http\Controllers\Driver\Auth\RegisterController;
use App\Http\Controllers\Driver\DashboardController;
use App\Http\Controllers\Driver\ProfileController;
use App\Http\Controllers\Driver\LiveTrackingController;
use App\Http\Controllers\Driver\OrderController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/', [AuthController::class, 'index'])->name('driver.login');
Route::post('/login/send-otp', [AuthController::class, 'sendLoginOtp'])->name('driver.login.send_otp');
Route::post('/login/verify-otp', [AuthController::class, 'verifyLoginOtp'])->name('driver.login.verify_otp');
Route::post('/logout', [AuthController::class, 'logout'])->name('driver.logout');

// Registration routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('driver.register');
Route::post('/register/send-otp', [RegisterController::class, 'sendOtp'])->name('driver.register.send_otp');
Route::post('/register/verify-otp', [RegisterController::class, 'verifyOtp'])->name('driver.register.verify_otp');
Route::post('/register/submit', [RegisterController::class, 'register'])->name('driver.register.submit');

Route::middleware('driver')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('driver.dashboard');
    Route::get('/orders', [DashboardController::class, 'orders'])->name('driver.orders');
    Route::get('/earnings', [DashboardController::class, 'earnings'])->name('driver.earnings');

    // Wallet & Payouts
    Route::get('/wallet', [\App\Http\Controllers\Driver\WalletController::class, 'index'])->name('driver.wallet');
    Route::post('/wallet/claim', [\App\Http\Controllers\Driver\WalletController::class, 'requestPayout'])->name('driver.wallet.claim');

    // Live Tracking
    Route::post('/update-location', [LiveTrackingController::class, 'updateLocation'])->name('driver.update_location');

    // Order Management
    Route::post('/order/update-status/{id}', [OrderController::class, 'updateStatus'])->name('driver.order.update_status');
    Route::post('/order/initiate-online-payment/{id}', [OrderController::class, 'initiateOnlinePayment'])->name('driver.order.initiate_online_payment');
    Route::post('/order/check-payment-status/{id}', [OrderController::class, 'checkPaymentStatus'])->name('driver.order.check_payment_status');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('driver.profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('driver.profile.update');
    Route::post('/profile/update-documents', [ProfileController::class, 'updateDocuments'])->name('driver.profile.update_documents');
});
