<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\VendorRegistrationController;
use App\Http\Controllers\API\VendorBankController;

// Public routes
Route::post('/vendor-login', [VendorRegistrationController::class, 'login']);
Route::post('/create-user', [UserController::class, 'createUser']);
Route::post('/vendors', [VendorRegistrationController::class, 'store']); // Register new vendor

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('vendors', VendorRegistrationController::class)->except(['store']);

    Route::post('/vendor-update', [VendorRegistrationController::class, 'Registration']);

    Route::post('/vendor-logout', [VendorRegistrationController::class, 'logout']);

    // Bank details
    Route::post('/vendor-bank', [VendorBankController::class, 'store']);
    Route::get('/vendor/bank-details', [VendorBankController::class, 'show']);
});
