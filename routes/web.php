<?php
use App\Models\VendorRegistration;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\VendorController;
use App\Http\Controllers\API\VendorRegistrationController;
use App\Http\Controllers\Rider\RiderApiController;
use App\Http\Controllers\Category\API\CategoryController;
use App\Http\Controllers\Banner\API\BannerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\User\API\UserApiController;


Route::get('/login', function () {
    return view('freshcut.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->withInput();
});

Route::middleware('auth')->group(function () {

    //for Admin
    Route::get('/', [UserController::class, 'index']);
    Route::get('/mangeadmin',[UserController::class,'showall'])->name('user');

    Route::post('/mangeadmin', [UserController::class, 'createUser'])->name('users.createUser');


    //prducts add
    Route::get('/addproduct', fn() => view('freshcut.addProduct'));
    Route::get('/banner', fn() => view('freshcut.banner'));
   

    
    Route::get('/inventory', fn() => view('freshcut.inventory'));
   
    Route::get('/notification', fn() => view('freshcut.notification'));
    Route::get('/offer', fn() => view('freshcut.offer'));
    Route::get('/order', fn() => view('freshcut.order'));
//   Route::get('/partner', function () {
//     $vendors = VendorRegistration::all();  // fetch all vendors
//     return view('freshcut.partner', ['vendors' => $vendors]);
// })->middleware('auth');

    Route::get('/partner',[VendorRegistrationController::class,'index'])->name('partner');







    //for user details
    Route::get('/users',[UserApiController::class,'index'])->name('user');

    Route::get('/promoCode', fn() => view('freshcut.promoCode'));
    Route::get('/report', fn() => view('freshcut.report'));
    //for rider compact
    Route::get('/rider',[RiderApiController::class,'index'])->name('rider');



    //for Banner
    Route::patch('/banners/{id}/toggle-status', [BannerController::class, 'toggleStatus'])->name('banner.toggle');
    Route::delete('/banners/{id}', [BannerController::class, 'destroy'])->name('banner.destroy');
    Route::get('/banner',[BannerController::class,'index'])->name('banners');
    Route::post('/banner', [BannerController::class, 'store'])->name('banner.store');

    //category
    Route::get('/category',[CategoryController::class,'index'])->name('categories');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');

    Route::get('/role', fn() => view('freshcut.role'));
    Route::get('/transaction', fn() => view('freshcut.transaction'));

//  Route::get('/users', fn() => view('freshcut.users'));

// Edit vendor form (returns a Blade view)
Route::get('/vendors/{id}/edit', [VendorController::class, 'edit'])->name('vendors.edit');

// Update vendor (form submission)
Route::put('/vendors/{id}', [VendorController::class, 'update'])->name('vendors.update');

// Delete vendor
Route::delete('/vendors/{id}', [VendorController::class, 'destroy'])->name('vendors.destroy');


    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    })->name('logout');
});
