<?php
use App\Models\VendorRegistration;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\VendorController;
use App\Http\Controllers\API\VendorRegistrationController;
use App\Http\Controllers\Rider\RiderApiController;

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
    Route::get('/', [UserController::class, 'index']);
    Route::get('/addproduct', fn() => view('freshcut.addProduct'));
    Route::get('/banner', fn() => view('freshcut.banner'));
    Route::get('/category', fn() => view('freshcut.category'));
    Route::get('/inventory', fn() => view('freshcut.inventory'));
    Route::get('/mangeadmin', fn() => view('freshcut.mangeadmin'));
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
