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
use App\Http\Controllers\Products\API\ProdcutsApiController;


//for create products api

Route::post('/products', [ProductsApiController::class, 'store']);




// for vendor login
Route::post('/vendor-login', [VendorRegistrationController::class, 'login']);
// for create admin
Route::post('/create-user', [UserController::class, 'createUser']);
//for create vendors
Route::post('/vendors', [VendorRegistrationController::class, 'store']); // Register new vendor

//for store users
Route::post('/create-accounts-user',[UserApiController::class,'store']);




 // for login  admin
Route::post('/admin-login',[UserController::class,'login']);




//create rider signup
Route::post('/rider-create',[RiderApiController::class,'store']);
//Route for rider login

Route::post('/rider-login',[RiderApiController::class,'login']);

// Protected routes
Route::post('add/banner',[BannerController::class,'store']);







Route::middleware('auth:sanctum')->group(function () {


    //adminlogout 

    Route::post('/admin-logout', [UserController::class, 'logout']);

    //create Banner

    

    //create category

    Route::post('/add-category',[CategoryController::class,'store']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
//Rider Bank details
Route::post('/rider-bank-details',[RiderBankController::class ,'store']);

//for vendor update
Route::post('/vendor-update', [VendorRegistrationController::class, 'Registration']);

//for rider update Registration

Route::post('/rider-update', [RiderApiController::class, 'Registration']);
//for vendor update status
Route::post('/vendors/update-status', [VendorRegistrationController::class, 'updateStatus'])->name('vendors.updateStatus');
// In routes/api.php or web.php
Route::post('/vendors/toggle-status', [VendorRegistrationController::class, 'toggleStatus'])->name('vendors.toggleStatus');

   //vendor - update
//vendor logout
Route::post('/vendor-logout', [VendorRegistrationController::class, 'logout']);
    // Bank details
Route::post('/vendor-bank', [VendorBankController::class, 'store']);
Route::get('/vendor/bank-details', [VendorBankController::class, 'show']);

});
