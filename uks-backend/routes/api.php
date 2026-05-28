<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserApi\BannerController;
use App\Http\Controllers\UserApi\OrderController;
use App\Http\Controllers\UserApi\UserController;
use App\Http\Controllers\UserApi\TrackingController;

Route::get('banners', [BannerController::class, 'bannerList']);
Route::get('categoryList', [UserController::class, 'categoryList']);
Route::any('/product-list', [UserController::class, 'productList']);
Route::any('/product-details', [UserController::class, 'productDetails']);
Route::get('/search', [UserController::class, 'search']);
Route::get('/category-products/{category_id}', [UserController::class, 'categoryWiseProducts']);
Route::get('/product-ratings', [UserController::class, 'fetchProductRatings']);
Route::post('/log-activity', [UserController::class, 'logActivity']);
Route::get('/suggested-products', [UserController::class, 'getSuggestedProducts']);
Route::post('/contact-us', [UserController::class, 'contactUs']);

Route::post('/send-otp', [UserController::class, 'sendOtp']);
Route::post('/verify-otp', [UserController::class, 'verifyOtp']);
Route::post('/register', [UserController::class, 'register']);

Route::post('/loginSendOtp', [UserController::class, 'loginSendOtp']);
Route::post('/loginVerifyOtp', [UserController::class, 'loginVerifyOtp']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/profile', [UserController::class, 'profile']);
    Route::post('/update-profile', [UserController::class, 'updateProfile']);
    Route::post('/logout', [UserController::class, 'logout']);
    Route::post('/change-password', [UserController::class, 'changePassword']);
    Route::post('/add-rating', [UserController::class, 'addRating']);

    Route::post('/add-to-cart', [UserController::class, 'addToCart']);
    Route::post('/remove-cart', [UserController::class, 'removeCart']);
    Route::any('/cartList', [UserController::class, 'cartList']);
    Route::any('/updateCart', [UserController::class, 'updateCart']);
    Route::any('/addAddress', [UserController::class, 'addAddress']);

    Route::get('/address-list', [UserController::class, 'addressList']);
    Route::get('/address-details/{id}', [UserController::class, 'addressDetails']);
    Route::post('/update-address', [UserController::class, 'updateAddress']);
    Route::delete('/delete-address/{id}', [UserController::class, 'deleteAddress']);

    Route::any('/placeOrder', [OrderController::class, 'placeOrder']);
    Route::any('/verifyPayment', [OrderController::class, 'verifyPayment']);
    Route::any('/buyNow', [OrderController::class, 'buyNow']);
    Route::any('/orderList', [OrderController::class, 'orderList']);
    Route::any('/orderDetails/{id}', [OrderController::class, 'orderDetails']);
    Route::get('/track-order/{id}', [TrackingController::class, 'trackOrder']);
    Route::any('/order/cancel/{id}', [OrderController::class, 'cancelOrder']);
    Route::any('cancelledOrderList', [OrderController::class, 'cancelledOrderList']);
    Route::post('/get-delivery-charge', [OrderController::class, 'getDeliveryChargeAsPerProduct']);
    Route::post('/get-cart-delivery-charge', [OrderController::class, 'getCartDeliveryCharge']);
});
