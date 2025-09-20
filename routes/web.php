
<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\VendorController;
use App\Http\Controllers\API\VendorRegistrationController;
use App\Http\Controllers\Rider\RiderApiController;
use App\Http\Controllers\Category\API\CategoryController;
use App\Http\Controllers\Banner\API\BannerController;
use App\Http\Controllers\User\API\UserApiController;
use App\Http\Controllers\Role\API\RoleApiController;
use App\Http\Controllers\Order\API\OrderApiController;
use App\Http\Controllers\Inventory\API\VendorInventoryController;
use App\Http\Controllers\Notification\API\NotificationController;
use App\Http\Controllers\Offer\API\OfferApiController;

use App\Http\Controllers\Products\API\ProdcutsApiController;



// ------------------- AUTH ROUTES -------------------

Route::get('/login', fn() => view('freshcut.login'))->name('login');
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// ------------------- ROLE ROUTES -------------------

Route::post('/roles/store', [RoleApiController::class, 'store'])->name('roles.store');
Route::get('/role', [RoleApiController::class, 'showall'])->name('roles');

// ------------------- PROTECTED ROUTES -------------------
Route::get('/allvendor',[OrderApiController::class,'showallorders']);

Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/', [UserController::class, 'index'])->name('home');

    // Admin Management
    Route::get('/mangeadmin', [UserController::class, 'showall'])->name('manageradmin');
    Route::post('/mangeadmin', [UserController::class, 'createUser'])->name('users.createUser');
Route::post('/vendors/toggle-status', [VendorRegistrationController::class, 'toggleStatus'])->name('vendors.toggleStatus');
    Route::post('/vendors/update-status', [VendorController::class, 'updateStatus'])->name('vendors.updateStatus');

    // Products
    // Route::get('/addproduct', fn() => view('freshcut.addProduct'))->middleware('permission:product');
    Route::get('/addproduct', [ProdcutsApiController::class, 'index'])->name('addproduct');
    Route::post('/addproduct',[ProdcutsApiController::class,'store'])->name('addproduct.store');
    Route::put('/products/{id}/update', [ProdcutsApiController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProdcutsApiController::class, 'destroy'])->name('products.destroy');


    // Banners
    Route::get('/banner', [BannerController::class, 'index'])->name('banners')->middleware('permission:banner');
    Route::post('/banner', [BannerController::class, 'store'])->name('banner.store');
    Route::patch('/banners/{id}/toggle-status', [BannerController::class, 'toggleStatus'])->name('banner.toggle');
    Route::delete('/banners/{id}', [BannerController::class, 'destroy'])->name('banner.destroy');

    // Inventory
    Route::get('/inventory', [VendorInventoryController::class, 'getInventoryData'])->name('inventory')->middleware('permission:inventory');

    // Route::get('/inventory', fn() => view('freshcut.inventory'))->name('inventory')->middleware('permission:inventory');

    // Notifications & Offers
    Route::get('/notification', [NotificationController::class, 'showNotifications'])
    ->name('notification')
    ->middleware('permission:notification');
Route::get('/notification/{id}/resend', [NotificationController::class, 'resendNotification'])->name('notification.resend');
Route::delete('/notification/{id}/delete', [NotificationController::class, 'deleteNotification'])->name('notification.delete');

    // Route::get('/notification', fn() => view('freshcut.notification'))->name('notification')->middleware('permission:notification');
    // Route::get('/offer', fn() => view('freshcut.offer'))->name('offer')->middleware('permission:offer');
Route::get('/offer', [OfferApiController::class, 'offer'])->name('offer')->middleware('permission:offer');

    // Orders
Route::get('/order', [OrderApiController::class, 'showAllOrders'])->name('order')->middleware('permission:order');

    // Partners (vendors)
    Route::get('/partner', [VendorRegistrationController::class, 'index'])->name('partner')->middleware('permission:partner');
    Route::get('/vendors/{id}/edit', [VendorController::class, 'edit'])->name('vendors.edit');
    Route::put('/vendors/{id}', [VendorController::class, 'update'])->name('vendors.update');
    Route::delete('/vendors/{id}', [VendorController::class, 'destroy'])->name('vendors.destroy');

    // Promo Code
    Route::get('/promoCode', fn() => view('freshcut.promoCode'))->name('promoCode')->middleware('permission:promoCode');

    // Reports
    Route::get('/report', fn() => view('freshcut.report'))->name('report')->middleware('permission:report');

    // Riders
    Route::get('/rider', [RiderApiController::class, 'index'])->name('rider')->middleware('permission:rider');
    Route::post('/rider/toggle-status/{id}', [RiderApiController::class, 'toggleStatus'])->name('rider.toggleStatus');

    // Categories
    Route::get('/category', [CategoryController::class, 'index'])->name('categories')->middleware('permission:category');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::post('/category/{id}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('category.toggleStatus');
    Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
    Route::post('/category/update/{id}', [CategoryController::class, 'updatecategory'])->name('category.update');

    // Transactions
    Route::get('/transaction', fn() => view('freshcut.transaction'))->name('transaction')->middleware('permission:transaction');

    
    // User API Details
    Route::get('/users', [UserApiController::class, 'index'])->name('user')->middleware('permission:users');
    Route::post('/users/toggle-status', [UserApiController::class, 'toggleStatus'])->name('users.toggleStatus');

});
