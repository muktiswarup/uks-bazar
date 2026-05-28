<?php

use App\Http\Controllers\Admin\Auth\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\GroceryCatController;
use App\Http\Controllers\Admin\GroceryController;
use App\Http\Controllers\Admin\GrocerySubCatController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\FoodMenuController;
use App\Http\Controllers\Admin\FoodItemController;
use App\Http\Controllers\Admin\DeliveryFeeSlabController;
use App\Http\Controllers\Admin\DeliveryPayoutController;
use App\Http\Controllers\Admin\ProductOfferController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\PincodeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'index'])->name('admin.login');
Route::get('/login', [AuthController::class, 'index']);
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    Route::resource('grocery_cats', GroceryCatController::class);
    Route::resource('grocery-sub-category', GrocerySubCatController::class);
    Route::resource('banner', BannerController::class);
    Route::resource('pages', PageController::class);
    Route::resource('customers', CustomerController::class);

    // Food Menu routes
    Route::resource('food-menu', FoodMenuController::class);
    Route::resource('food-item', FoodItemController::class);
    Route::get('food-item/{id}/ratings', [FoodItemController::class, 'ratings'])->name('food-item.ratings');
    Route::put('food-item/update-delivery/{id}', [FoodItemController::class, 'updateDelivery'])->name('food-item.updateDelivery');
    Route::put('food-item/update-profit/{id}', [FoodItemController::class, 'updateProfit'])->name('food-item.updateProfit');

    // Orders routes
    Route::get('orders/list/{type}', [OrderController::class, 'index'])->name('orders.index')->where('type', 'ecommerce|food');
    Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/assign/{id}', [OrderController::class, 'assignDriver'])->name('orders.assign');
    Route::post('orders/status/{id}', [OrderController::class, 'updateStatus'])->name('orders.status.update');

    Route::resource('deliveryboys', DriverController::class);
    Route::put('deliveryboys/status/{id}', [DriverController::class, 'changeStatus'])->name('deliveryboys.changeStatus');

    Route::get('vendors/grocery', [VendorController::class, 'groceryVendors'])->name('vendors.grocery');
    Route::get('vendors/restaurant', [VendorController::class, 'restaurantVendors'])->name('vendors.restaurant');
    Route::put('vendors/status/{id}', [VendorController::class, 'changeStatus'])->name('vendors.changeStatus');
    Route::put('vendors/toggle-assignment/{id}', [VendorController::class, 'toggleAssignmentPermission'])->name('vendors.toggleAssignmentPermission');
    Route::get('vendors/show/{type}/{id}', [VendorController::class, 'show'])->name('vendors.show');

    Route::get('grocery', [GroceryController::class, 'index'])->name('grocery.index');
    Route::get('grocery/show/{id}', [GroceryController::class, 'show'])->name('grocery.show');
    Route::get('grocery/{id}/ratings', [GroceryController::class, 'ratings'])->name('grocery.ratings');
    Route::put('grocery/update-delivery/{id}', [GroceryController::class, 'updateDelivery'])->name('grocery.updateDelivery');
    Route::put('grocery/update-profit/{id}', [GroceryController::class, 'updateProfit'])->name('grocery.updateProfit');

    // Delivery Fee Slab Routes
    Route::get('delivery-fee-slabs/{type}', [DeliveryFeeSlabController::class, 'index'])->name('delivery-fee-slabs.index');
    Route::post('delivery-fee-slabs/{type}', [DeliveryFeeSlabController::class, 'store'])->name('delivery-fee-slabs.store');
    Route::put('delivery-fee-slabs/{id}', [DeliveryFeeSlabController::class, 'update'])->name('delivery-fee-slabs.update');
    Route::delete('delivery-fee-slabs/{id}', [DeliveryFeeSlabController::class, 'destroy'])->name('delivery-fee-slabs.destroy');
    Route::put('delivery-fee-slabs/status/{id}', [DeliveryFeeSlabController::class, 'changeStatus'])->name('delivery-fee-slabs.changeStatus');

    // Delivery Partner Payout Routes (Single Record Management)
    Route::get('delivery-payout/{type}', [DeliveryPayoutController::class, 'index'])->name('delivery-payout.index');
    Route::post('delivery-payout/{type}/update', [DeliveryPayoutController::class, 'update'])->name('delivery-payout.update');

    // Wallet Payout Claims
    Route::get('payouts', [\App\Http\Controllers\Admin\PayoutController::class, 'index'])->name('admin.payouts.index');
    Route::post('payouts/process/{id}', [\App\Http\Controllers\Admin\PayoutController::class, 'process'])->name('admin.payouts.process');

    // Vendor Payout Claims
    Route::get('vendor-payouts', [\App\Http\Controllers\Admin\VendorPayoutController::class, 'index'])->name('admin.vendor-payouts.index');
    Route::post('vendor-payouts/process/{id}', [\App\Http\Controllers\Admin\VendorPayoutController::class, 'process'])->name('admin.vendor-payouts.process');

    // Product Offers
    Route::resource('product-offers', ProductOfferController::class);
    Route::get('product-offers/get-products/{category_id}', [ProductOfferController::class, 'getProductsByCategory']);
    Route::get('product-offers/get-variants/{product_id}', [ProductOfferController::class, 'getVariantsByProduct']);

    // Contact Messages
    Route::resource('contact-messages', ContactMessageController::class);
    Route::post('contact-messages/reply/{id}', [ContactMessageController::class, 'reply'])->name('contact-messages.reply');

    // Pincode Management
    Route::resource('pincode', PincodeController::class);
});
