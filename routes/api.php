<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\VendorRegistrationController;
use App\Http\Controllers\Vendor\API\VendorAddressController;
use App\Http\Controllers\Offer\API\OfferApiController;

use App\Http\Controllers\API\VendorBankController;
use App\Http\Controllers\User\API\UserApiController;
use App\Http\Controllers\User\API\UserAdressController;
use App\Http\Controllers\Rider\RiderApiController;
use App\Http\Controllers\Rider\RiderBankController;
use App\Http\Controllers\Rider\TransactionAPI\RiderWalletController;

use App\Http\Controllers\Category\API\CategoryController;
use App\Http\Controllers\Banner\API\BannerController;
use App\Http\Controllers\Products\API\ProdcutsApiController; // ✅ typo fixed
use App\Http\Controllers\Order\API\OrderApiController;
use App\Http\Controllers\Order\API\OrderItemApiController;
use App\Http\Controllers\Cart\API\CartApiController;
use App\Http\Controllers\Inventory\API\VendorInventoryController;


use App\Http\Controllers\Notification\API\PersonController;
use App\Http\Controllers\Notification\API\NotificationController;

// ------------------ Public Routes ------------------


Route::get('/persons', [PersonController::class, 'getAllPersons'])->name('api.persons');
Route::post('/notifications', [NotificationController::class, 'store'])->name('api.notifications');

// Vendor

Route::post('/vendor/login', [VendorRegistrationController::class, 'login']);
Route::post('/vendors/signup', [VendorRegistrationController::class, 'store']);
Route::middleware('auth:sanctum')->post('/vendor/update-location', [VendorRegistrationController::class, 'updateLocation']);
Route::get('/vendor/showorders', [VendorRegistrationController::class, 'showorders']);
Route::post('/vendor/order/accept/{orderId}', [VendorRegistrationController::class, 'acceptOrder'])->middleware('auth:sanctum');

// Admin


Route::put('/offers/{id}/toggle', [OfferApiController::class, 'toggleStatus'])->name('api.toggle');
Route::delete('/offers/{id}/destroy', [OfferApiController::class, 'destroy'])->name('api.destroy');

Route::prefix('offers')->group(function () {
    Route::get('/', [OfferApiController::class, 'index'])->name('api.offers');
    Route::post('/', [OfferApiController::class, 'store']);
    Route::get('/{id}', [OfferApiController::class, 'show']);
    Route::put('/{id}', [OfferApiController::class, 'update']);
    Route::delete('/{id}', [OfferApiController::class, 'destroy']);
});


Route::post('/create-user', [UserController::class, 'createUser']);
Route::post('/admin-login', [UserController::class, 'login']);

// Rider
Route::post('/rider/signup', [RiderApiController::class, 'store']);

Route::post('/rider/login', [RiderApiController::class, 'login']);

Route::middleware('auth:sanctum')->post('/rider/update/location', [RiderApiController::class, 'updateLocation']);
Route::middleware('auth:sanctum')->post('/rider/addwallet', [RiderWalletController::class, 'addwallet']);

Route::middleware('auth:sanctum')->post('/rider/order/accept/{orderId}', [RiderApiController::class, 'acceptOrder']);
Route::middleware('auth:sanctum')->post('/rider/order/picked/{orderId}', [RiderApiController::class, 'pickupOrder']);
Route::middleware('auth:sanctum')->post('/rider/order/deliver/{orderId}', [RiderApiController::class, 'deliverOrder']);
Route::post('/rider/toggle-status/{id}', [RiderApiController::class, 'toggleStatus']);

// Users
Route::post('/user/signup', [UserApiController::class, 'store']);
Route::post('/user/login', [UserApiController::class, 'login']);


// Products (store product - public access for now, consider protecting later)
Route::post('/products', [ProdcutsApiController::class, 'store']);

Route::get('/user/getproduct/{product_id}', [ProdcutsApiController::class, 'getProduct']);

// Order APIs — make these 🔐 protected!

Route::get('/order-items', [OrderItemApiController::class, 'index']);
Route::get('/order-items/{id}', [OrderItemApiController::class, 'show']);
Route::get('/order-details',[OrderApiController::class,'showAllOrders']);
//for reset password

Route::post('/user/reset/send-otp', [UserApiController::class, 'sendResetOtp']);

Route::post('/vendor/reset/send-otp', [VendorRegistrationController::class, 'sendResetOtp']);

Route::get('/user/getbanners',[BannerController::class,'getbanners']);

// ------------------ Protected Routes (auth:sanctum) ------------------
Route::get('/user/get/category',[CategoryController::class,'getcategoryusers']);
Route::get('/category/{id}/products', [CategoryController::class, 'getCategoryProducts']);

Route::get('/bestseller/products',[ProdcutsApiController::class,'bestproducts']);

Route::middleware('auth:sanctum')->group(function () {

Route::get('/user/notifications', [NotificationController::class, 'getUserNotifications']);
Route::get('/partner/notifications', [NotificationController::class, 'getpartnerNotifications']);




    Route::post('/rider/registration', [RiderApiController::class, 'Registration']);

    Route::post('/rider/signup/verify/otp', [RiderApiController::class, 'verifyOtp']);



    Route::post('/user/addaddress', [UserAdressController::class, 'storeAddress']);
    Route::post('/user/activeaddress/{id}',[UserAdressController::class,'activateAddress']);
    Route::delete('/user/delete/address/{id}',[UserAdressController::class,'deleteAddress']);
    Route::post('/user/update/address/{id}',[UserAdressController::class,'updateaddress']);

    Route::get('/user/get/address',[UserApiController::class,'geruseraddress']);


    //for password reset

Route::post('/user/verify/reset/otp',[UserApiController::class,'verifyResetOtp']);
Route::post('/user/reset-password', [UserApiController::class, 'resetPassword']);


  //user profile when user signup 
Route::post('/user/signup/verify/otp', [UserApiController::class, 'verifyOtp']);
Route::get('/user/myorders',[UserApiController::class,'myorder']);
Route::get('/user/profile',[UserApiController::class,'getProfile']);
Route::post('/user/logout',[UserApiController::class,'logout']);
Route::post('/user/updateprofile',[UserApiController::class,'updateprofile']);
Route::post('/user/cart/addcart/{product_id}', [CartApiController::class, 'addToCart']);


 Route::get('/view/cart', [CartApiController::class, 'viewCart']);
 
    Route::post('/cart/update/{product_id}', [CartApiController::class, 'updateCart']);
    Route::delete('/cart/remove/{product_id}', [CartApiController::class, 'removeFromCart']);

Route::post('/user/orders', [OrderApiController::class, 'store']);
Route::post('/order-items', [OrderItemApiController::class, 'store']);

    // Logout 
    Route::post('/admin-logout', [UserController::class, 'logout']);
    Route::post('/vendor/logout', [VendorRegistrationController::class, 'logout']);

    // Banner
    Route::post('/add/banner', [BannerController::class, 'store']);

    // Category
    Route::post('/add-category', [CategoryController::class, 'store']);
// Example API route
    Route::post('/user/addtocart',[ProdcutsApiController::class,'addtocart']);

    // Rider Bank
    Route::post('/rider/bank-details', [RiderBankController::class ,'store']);

    // Vendor
    Route::post('/vendor/registration', [VendorRegistrationController::class, 'Registration']);

    Route::post('/vendor/update/registration', [VendorRegistrationController::class, 'updateRegistration']);

    Route::post('/vendor/signup/verify/otp',[VendorRegistrationController::class,'verifyOtp']);
    Route::post('/vendor/verify/reset/otp',[VendorRegistrationController::class,'verifyResetOtp']);
    Route::post('/vendor/reset-password', [VendorRegistrationController::class, 'resetPassword']);
    Route::post('/vendors/update-status', [VendorRegistrationController::class, 'updateStatus'])->name('vendors.updateStatus');

    Route::post('/vendors/toggle-status', [VendorRegistrationController::class, 'toggleStatus'])->name('vendors.toggleStatus');
    Route::get('/vendor/getprofile', [VendorRegistrationController::class, 'getprofile']);
    Route::get('/vendor/showorders', [VendorRegistrationController::class, 'showorders']);
    Route::get('/vendor/get/pendingorders', [VendorRegistrationController::class, 'getpendingorders']);
    Route::get('/vendor/get/pendingorders/count', [VendorRegistrationController::class, 'getpendingorderscount']);
    Route::post('/vendor/status/change',[VendorRegistrationController::class,'availablechangestatus']);
    Route::get('/vendor/get/neworders', [VendorRegistrationController::class, 'neworders']);
    Route::get('/vendor/get/neworders/count', [VendorRegistrationController::class, 'neworderscount']);

    Route::get('/vendor/get/completedorders', [VendorRegistrationController::class, 'getcompletedorders']);

    Route::get('/vendor/get/completedorders/count', [VendorRegistrationController::class, 'getcompletedorderscount']);

    Route::prefix('vendor/inventory')->group(function () {
        Route::get('/', [VendorInventoryController::class, 'index']); // list all
        Route::post('/add/product/', [VendorInventoryController::class, 'store']); // create/update
        Route::get('/product', [VendorInventoryController::class, 'showOrdersStocksCount']); // view one
        Route::get('/get/category',[CategoryController::class,'getcategory']);
    });

    Route::post('/vendor/address/store', [VendorAddressController::class, 'store']);
    Route::get('/vendor/address', [VendorAddressController::class, 'show']);
    Route::delete('vendor/delete/address', [VendorAddressController::class, 'destroy']);
    Route::post('/vendor/bankdetails', [VendorBankController::class, 'store']);
    Route::get('/vendor/getbankdetails', [VendorBankController::class, 'show']);
    Route::post('/vendor/delete/bankdetails', [VendorBankController::class, 'deletebankdetails']);

    // Rider update

    // Authenticated user info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // ✅ (Optional) Move order + order-items APIs inside this group for auth protection
    // Route::post('/orders', [OrderApiController::class, 'store']);
    // Route::post('/order-items', [OrderItemApiController::class, 'store']);
});
