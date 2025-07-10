<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\VendorRegistrationController;
use App\Http\Controllers\API\VendorBankController;
use App\Http\Controllers\User\API\UserApiController;
use App\Http\Controllers\Rider\RiderApiController;
use App\Http\Controllers\Rider\RiderBankController;
use App\Http\Controllers\Category\API\CategoryController;
use App\Http\Controllers\Banner\API\BannerController;
use App\Http\Controllers\Products\API\ProductsApiController; // ✅ typo fixed
use App\Http\Controllers\Order\API\OrderApiController;
use App\Http\Controllers\Order\API\OrderItemApiController;

// ------------------ Public Routes ------------------

// Vendor
Route::post('/vendor-login', [VendorRegistrationController::class, 'login']);
Route::post('/vendors', [VendorRegistrationController::class, 'store']);
Route::middleware('auth:sanctum')->post('/vendor/update-location', [VendorRegistrationController::class, 'updateLocation']);
Route::middleware('auth:sanctum')->get('/vendor/showorders', [VendorRegistrationController::class, 'showorders']);
Route::post('/vendor/order/accept/{orderId}', [VendorRegistrationController::class, 'acceptOrder'])->middleware('auth:sanctum');

// Admin
Route::post('/create-user', [UserController::class, 'createUser']);
Route::post('/admin-login', [UserController::class, 'login']);

// Rider
Route::post('/rider-create', [RiderApiController::class, 'store']);
Route::post('/rider-login', [RiderApiController::class, 'login']);
Route::middleware('auth:sanctum')->post('/rider/update-location', [RiderApiController::class, 'updateLocation']);
Route::middleware('auth:sanctum')->post('/rider/order/accept/{orderId}', [RiderApiController::class, 'acceptOrder']);
Route::middleware('auth:sanctum')->post('/rider/order/picked/{orderId}', [RiderApiController::class, 'pickupOrder']);
Route::middleware('auth:sanctum')->post('/rider/order/deliver/{orderId}', [RiderApiController::class, 'deliverOrder']);
Route::post('/rider/toggle-status/{id}', [RiderApiController::class, 'toggleStatus']);

// Users
Route::post('/create-accounts-user', [UserApiController::class, 'store']);
Route::post('/user-login', [UserApiController::class, 'login']);


// Products (store product - public access for now, consider protecting later)
Route::post('/products', [ProductsApiController::class, 'store']);

// Order APIs — make these 🔐 protected!

Route::get('/order-items', [OrderItemApiController::class, 'index']);
Route::get('/order-items/{id}', [OrderItemApiController::class, 'show']);
Route::get('/order-details',[OrderApiController::class,'showAllOrders']);


Route::post('/user/send-otp', [UserApiController::class, 'sendOtp']);
Route::post('/user/verify-otp', [UserApiController::class, 'verifyOtp']);
Route::post('/user/reset-password', [UserApiController::class, 'resetPassword']);

// ------------------ Protected Routes (auth:sanctum) ------------------

Route::middleware('auth:sanctum')->group(function () {

  //user profile
Route::get('/user/getprofile',[UserApiController::class,'getProfile']);
Route::post('/user/logout',[UserApiController::class,'logout']);
Route::post('/user/updateprofile',[UserApiController::class,'updateprofile']);


Route::post('/orders', [OrderApiController::class, 'store']);
Route::post('/order-items', [OrderItemApiController::class, 'store']);

    // Logout 
    Route::post('/admin-logout', [UserController::class, 'logout']);
    Route::post('/vendor-logout', [VendorRegistrationController::class, 'logout']);

    // Banner
    Route::post('/add/banner', [BannerController::class, 'store']);

    // Category
    Route::post('/add-category', [CategoryController::class, 'store']);

    // Rider Bank
    Route::post('/rider-bank-details', [RiderBankController::class ,'store']);

    // Vendor
    Route::post('/vendor-update', [VendorRegistrationController::class, 'Registration']);
    Route::post('/vendors/update-status', [VendorRegistrationController::class, 'updateStatus'])->name('vendors.updateStatus');
    Route::post('/vendors/toggle-status', [VendorRegistrationController::class, 'toggleStatus'])->name('vendors.toggleStatus');
    Route::post('/vendor-bank', [VendorBankController::class, 'store']);
    Route::get('/vendor/bank-details', [VendorBankController::class, 'show']);

    // Rider update
    Route::post('/rider-update', [RiderApiController::class, 'Registration']);

    // Authenticated user info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // ✅ (Optional) Move order + order-items APIs inside this group for auth protection
    // Route::post('/orders', [OrderApiController::class, 'store']);
    // Route::post('/order-items', [OrderItemApiController::class, 'store']);
});
