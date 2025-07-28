<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Storage; // ✅ This is correct
 // ✅ This should be here — on top, outside class
use App\Http\Controllers\API\Illuminate\Support\Facades\Storage;
use App\Models\VendorRegistration;
use App\Models\VendorInventory;
use App\Models\VendorBank;
use App\Models\VendorAddress;

use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\RiderRegistration;
use App\Models\Orderitem;

class VendorRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */

 public function acceptOrder($orderId)
{
    $vendor = auth()->user();
    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
   $vendorid = $vendor->id;
$vendoradd = VendorAddress::where('vendor_id', $vendorid)->first();

if (!$vendoradd) {
    return response()->json(['error' => 'Vendor address not found'], 404);
}


    $order = Order::where('id', $orderId)
        ->where('vendor_id', $vendor->id)
        ->where('status', 'pending')
        ->first();

    if (!$order) {
        return response()->json(['error' => 'Order not found or unauthorized'], 404);
    }

    $order->status = 'vendor_accepted';
    $order->save();
    $order = Order::where('id', $orderId)
        ->where('vendor_id', $vendor->id)
        ->first();
    // ✅ Use vendor's shop coordinates

    $latitude = $vendoradd->latitude;
    $longitude = $vendoradd->longitude;

    
    // ✅ Find nearest available rider within 4 KM of vendor
    // Dump and die BEFORE the query
$nearestRider = DB::table('rider_addresses')
    ->join('rider_registration', 'rider_addresses.rider_id', '=', 'rider_registration.id')
    ->select('rider_registration.id', 'rider_addresses.latitude', 'rider_addresses.longitude')
    ->selectRaw(
        "(6371 * acos(cos(radians(?)) * cos(radians(rider_addresses.latitude)) * cos(radians(rider_addresses.longitude) - radians(?)) + sin(radians(?)) * sin(radians(rider_addresses.latitude)))) AS distance",
        [$latitude, $longitude, $latitude]
    )
    ->where('rider_registration.status', 'active')
    ->where('rider_registration.availability', 'available')
    ->whereNotNull('rider_addresses.latitude')
    ->whereNotNull('rider_addresses.longitude')
    ->having('distance', '<=', 40)
    ->orderBy('distance')
    ->first();

         // Check karo yeh values proper hain
        // return $nearestRider;
    if (!$nearestRider) {
        return response()->json(['message' => 'No available rider found nearby'], 404);
    }

    // ✅ Assign rider to order
    $order->rider_id = $nearestRider->id;
    $order->save();

    // ✅ Mark rider as unavailable
    \App\Models\RiderRegistration::where('id', $nearestRider->id)->update([
        'availability' => 'unavailable'
    ]);
    Order::where('id',$orderId)->update([
        'rider_id' => $nearestRider->id
    ]);

    return response()->json([
        'message' => 'Order accepted and rider assigned successfully',
        'order_id' => $order->id,
        'rider_id' => $nearestRider->id
    ]);
}

     // show orders

public function showorders()
{
    $vendor = auth()->user(); // Get the authenticated vendor

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    // Just fetch and return the orders
    $orders = $vendor->orders; // uses the orders() relation

    return response()->json($orders);
}
public function getpendingorders()
{
    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $vendorId = $vendor->id;

    $pendingOrders = Order::where('vendor_id', $vendorId)
        ->whereIn('status', ['pending', 'picked'])       // ✅ include pending or picked
        ->whereDate('created_at', '!=', Carbon::today())
        ->with('order_items.product')                    // ✅ eager load
        ->latest()
        ->get();

    // Format created_at as dd/mm/yyyy
    

    return response()->json([
        'message' => 'Pending or picked orders fetched successfully.',
        'count' => $pendingOrders->count(),
        'orders' => $pendingOrders,
    ]);
}
public function getpendingorderscount()
{
    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $vendorId = $vendor->id;

    $pendingOrders = Order::where('vendor_id', $vendorId)
        ->whereIn('status', ['pending', 'picked'])       // ✅ include pending or picked
        ->whereDate('created_at', '!=', Carbon::today())
        ->with('order_items.product')                     // ✅ eager load
        ->latest()
        ->get();
    $pendingcount = $pendingOrders->count();
    return response()->json([
        'message' => " pending or picked orders fetched successfully.",
        'count' => $pendingcount,
        
        
    ]);
}
public function neworders()
{
    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $vendorId = $vendor->id;

    // ✅ Confirm vendor exists
    if (!VendorRegistration::find($vendorId)) {
        return response()->json(['error' => 'Vendor not found.'], 404);
    }

    // ✅ Fetch today's pending orders
    $todayOrders = Order::where('vendor_id', $vendorId)
        ->where('status', 'pending')
        ->whereDate('created_at', Carbon::today())
        ->with('order_items.product')
        ->latest()
        ->get();

    // Format created_at to dd/mm/yyyy
    

    return response()->json([
        'message' => 'new orders fetched successfully.',
        'orders' => $todayOrders
    ]);
}

public function neworderscount()
{
    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $vendorId = $vendor->id;

    // ✅ Confirm vendor exists
    if (!VendorRegistration::find($vendorId)) {
        return response()->json(['error' => 'Vendor not found.'], 404);
    }

    // ✅ Fetch today's pending orders
    $todayOrders = Order::where('vendor_id', $vendorId)
        ->where('status', 'pending')
        ->whereDate('created_at', Carbon::today())
        ->with('order_items.product') // Recommended if you need item/product data
        ->latest()
        ->get();
    $todayOrderscount = $todayOrders->count();
    return response()->json([
        'message' => 'new Orders orders fetched successfully.',
        'TodayOrdersCount' => $todayOrderscount
    ]);
}
public function getcompletedorders()
{
    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $vendorId = $vendor->id;

    if (!VendorRegistration::find($vendorId)) {
        return response()->json(['error' => 'Vendor not found.'], 404);
    }

    $completedOrders = Order::where('vendor_id', $vendorId)
        ->where('status', 'delivered')
        ->with('order_items.product')
        ->latest()
        ->get();

    return response()->json([
        'message' => 'Completed orders fetched successfully.',
        'completed_orders' => $completedOrders
    ]);
}




public function getcompletedorderscount()
{
    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $vendorId = $vendor->id;

    // ✅ Confirm vendor exists
    if (!VendorRegistration::find($vendorId)) {
        return response()->json(['error' => 'Vendor not found.'], 404);
    }

    // ✅ Fetch today's pending orders
    $todayOrders = Order::where('vendor_id', $vendorId)
        ->where('status', 'delivered')
       
        ->with('order_items.product') // Recommended if you need item/product data
        ->latest()
        ->get();
    $completedcount = $todayOrders->count();
    return response()->json([
        'message' => 'Completed orders pending orders fetched successfully.',
        'completed orders' => $completedcount
    ]);
}


public function index()
{
    // Get vendors with bank details and orders
    $vendors = VendorRegistration::with(['vendorBankDetail', 'orders.items'])
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    // Get all orders with related data
    $orders = VendorRegistration::with(['orders'])
        ->orderBy('created_at', 'desc')
        ->get();

    
    $todayOrders = Order::whereDate('created_at', Carbon::today())
        ->with('order_items.product')
        ->latest()
        ->get();
    
    $pendingOrders = Order::where('status','pending')
        // ->whereDate('created_at', Carbon::today())
        ->with('order_items.product')
        ->latest()
        ->get();
    $deliverdorders = Order::where('status','delivered')
        // ->whereDate('created_at', Carbon::today())
        ->with('order_items.product')
        ->latest()
        ->get();
    
    $deliverdorderscount = $deliverdorders->count();
    $pendingcount = $pendingOrders->count();
    $todayOrderscount = $todayOrders->count();
    // Count total orders
    $totalOrders = $orders->count();
    // return $orders;
    // return $totalOrders;

    // Get all inventory records for all vendors
    $inventory = VendorRegistration::with('vendorInventories.product')
    ->orderBy('created_at', 'desc')
    ->get();

    // return $inventory;
    // Pass all data to view
    return view('freshcut.partner', compact('vendors', 'orders', 'totalOrders', 'inventory','todayOrderscount','pendingcount','totalOrders','deliverdorderscount'));
}

public function updateLocation(Request $request)
{
    $validator = Validator::make($request->all(), [
        'latitude'      => 'required|numeric',
        'longitude'     => 'required|numeric',
        'address_line'  => 'nullable|string|max:255', // optional field
    ]);

    if ($validator->fails()) {
        return response()->json([
            'error' => 'Validation failed',
            'messages' => $validator->errors()
        ], 422);
    }

    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    // Check if address exists
    $vendorAddress = $vendor->vendorAddress;

    if ($vendorAddress) {
        // ✅ Update existing record
        $vendorAddress->update([
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
            'address_line' => $request->address_line ?? $vendorAddress->address_line, // retain old if not passed
        ]);
    } else {
        // ✅ Create new address
        $vendorAddress = $vendor->vendorAddress()->create([
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
            'address_line' => $request->address_line ?? null,
        ]);
    }

    return response()->json([
        'message' => 'Vendor location saved successfully',
        'data' => [
            'latitude'     => $vendorAddress->latitude,
            'longitude'    => $vendorAddress->longitude,
            'address_line' => $vendorAddress->address_line,
        ]
    ]);
}



public function updateStatus(Request $request)
{
    try {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendor_registration,id',
            'verification_status' => 'required|in:verify,reject',
        ]);

        $vendor = VendorRegistration::find($validated['vendor_id']);
        $vendor->verification_status = $validated['verification_status'];
        $vendor->save();

        return redirect('/partner')->with('success', 'Vendor verification status updated successfully');

    } catch (\Exception $e) {
        return redirect('/partner')->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}
public function toggleStatus(Request $request)
{
    try {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendor_registration,id',
        ]);

        $vendor = VendorRegistration::find($validated['vendor_id']);

        // Toggle status
        $vendor->status = $vendor->status === 'active' ? 'inactive' : 'active';
        $vendor->save();

        $statusText = $vendor->status === 'active' ? 'activated' : 'deactivated';

        return redirect('/partner')->with('success', "Vendor has been {$statusText} successfully!");

    } catch (\Exception $e) {
        return redirect('/partner')->with('error', 'Something went wrong. Please try again.');
    }
}


public function login(Request $request)
{
    $request->validate([
        'phone_number' => 'required',
        'password' => 'required',
    ]);

    $vendor = VendorRegistration::where('phone_number', $request->phone_number)->first();

    if (!$vendor || !Hash::check($request->password, $vendor->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $plainToken = $vendor->createToken('vendor-token')->plainTextToken;
    $tokenId = explode('|', $plainToken)[0];

    // 🔍 Check if this vendor has a bank detail row
    $hasBankDetails = VendorBank::where('vendor_id', $vendor->id)->exists();
    $bankStatus = $hasBankDetails ? 'completed' : 'pending';

    // ✅ Check profile completeness
    $profileFields = [
        'shop_name',
        'owner_name',
        'shop_address',
        'pin_code',
        'fssai_license_number',
        // 'food_license_number',
        'pan_number',
        'verification_status',
        'shop_photo',
        // 'fssai_license_photo',
        'food_license_photo',
    ];

    $missingFields = [];
    $countempty =0;
    foreach ($profileFields as $field) {
        if (empty($vendor->$field)) {
            $missingFields[] = $field;
            $countempty++;
            
        }
    }
    $missingregistration = 'completed';

    if($countempty>0){
         $missingregistration = 'pending';
    }

    $profileStatus = empty($missingFields) ? 'completed' : 'pending';

    return response()->json([
        'message' => 'Login successful',
        'token' => $plainToken,
        
        
        'bank_status' => $bankStatus,
       
        'profile_status' => $missingregistration,
        'vendor' => $vendor,
    ]);
}


// || ! Hash::check($request->password, $vendor->password

   

    /**
     * Show the form for creating a new resource.
     * (Not typically used in API)
     */
    public function create()
    {
        return response()->json(['message' => 'Display create form (not used in API)']);
    }

    /**
     * Store a newly created resource in storage.
     */
public function sendResetOtp(Request $request)
{
    $request->validate([
        'phone_number' => 'required|exists:vendor_registration,phone_number',
    ]);

    $vendor = VendorRegistration::where('phone_number', $request->phone_number)->first();

    $otp = rand(1000, 9999);

    $vendor->otp = $otp;
    $vendor->save();

    // 🔑 Create temporary token for OTP verification and password reset
    $token = $vendor->createToken('reset-token')->plainTextToken;

    return response()->json([
        'message' => 'OTP sent successfully',
        // 'otp' => $otp, // for testing only
        'token' => $token,
        'otp'=> $otp,
    ]);
}
public function verifyResetOtp(Request $request)
{   
    $vendor = $request->user(); // via Sanctum token

    if (!$vendor) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    // Use manual Validator for more control
    $validator = Validator::make($request->all(), [
        'otp' => 'required|digits:4',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    // Compare OTP
    if ((int)$vendor->otp !== (int)$request->otp) {
        return response()->json(['message' => 'Invalid OTP'], 422);
    }
    // Success: update vendor
    $verifiedOtp = $vendor->otp;
    $vendor->otp = null;
    $vendor->verify_status = 'verify';
    // return "hello";
    $vendor->save();

    return response()->json([
        'message' => 'OTP verified successfully',
        'verified_otp' => $verifiedOtp,
        'user' => $vendor,
    ]);
}




public function resetPassword(Request $request)
{
     $vendor = $request->user();

      if (!$vendor) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }
    $request->validate([
        'password' => 'required|string|min:6|confirmed',
    ]);

   

    if (!$vendor || $vendor->verify_status !== 'verify') {
        return response()->json(['message' => 'OTP not verified'], 403);
    }

    $vendor->password = Hash::make($request->password);
    $vendor->verify_status = 'pending'; // Optional: reset verify_status if you want
    $vendor->save();

    // ✅ Revoke token after password reset
    $vendor->tokens()->delete();

    return response()->json(['message' => 'Password reset successful']);
}



public function verifyOtp(Request $request)
{
    $validator = Validator::make($request->all(), [
        'otp' => 'required|digits:4', // ✅ Use 6 if you're generating 6-digit OTP
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    // ✅ Get authenticated vendor (assuming auth:sanctum middleware is used)
    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    if ((int)$vendor->otp !== (int)$request->otp) {
        return response()->json(['message' => 'Invalid OTP'], 422);
    }

    // ✅ OTP matched — update status and clear OTP
    $vendor->update([
        'otp' => null,
        'verify_status' => 'verify', // 🔄 Correct value as per DB column
    ]);

    return response()->json(['message' => 'OTP verified successfully'], 200);
}



   public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'first_name'             => 'required|string|max:100',
        'last_name'              => 'required|string|max:100',
        'phone_number'           => 'required|string|max:15|unique:rider_registration,phone_number',
        'password'               => 'required|string|min:6|confirmed',
        'email'                  => 'nullable|email|unique:rider_registration,email',
        'date_of_birth'          => 'nullable|date',
        'address'                => 'nullable|string',
        'pincode'                => 'nullable|string|max:10',
        'pan_number'             => 'nullable|string|max:20',
        'driving_licence_number' => 'nullable|string|max:50',
        'driving_licence_photo'  => 'nullable|string',
        'profile_photo'          => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $data = $request->all();
    $data['password'] = Hash::make($request->password);
    $data['otp'] = rand(1000, 9999); // ✅ OTP generation
    $data['verify_status'] = 'pending';

    // ✅ Unique rider code
    do {
        $data['rider_code'] = 'RIDER-' . strtoupper(Str::random(6));
    } while (RiderRegistration::where('rider_code', $data['rider_code'])->exists());

    $rider = RiderRegistration::create($data);

    // ✅ Sanctum token
    $token = $rider->createToken('RiderAuthToken')->plainTextToken;

    return response()->json([
        'message' => 'Rider registered successfully. Please verify your OTP.',
        'rider'   => $rider,
        'otp'     => $data['otp'], // ⚠️ for testing only
        'token'   => $token
    ], 201);
}

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $vendor = VendorRegistration::find($id);

        if (!$vendor) {
            return response()->json(['message' => 'Vendor not found'], 404);
        }

        return response()->json($vendor);
    }

    /**
     * Show the form for editing the specified resource.
     * (Not typically used in API)
     */
    public function edit($id)
    {
        return response()->json(['message' => 'Display edit form for vendor ID ' . $id]);
    }

    /**
     * Update the specified resource in storage.
     */
public function Registration(Request $request)
{
    try {
        $vendor = auth()->user();

        if (!$vendor) {
            return response()->json(['message' => 'Vendor not authenticated'], 401);
        }

        $validated = $request->validate([
            'shop_name'              => 'nullable|string|max:255',
            'owner_name'             => 'nullable|string|max:255',
            'shop_address'           => 'nullable|string|max:255',
            'pin_code'               => 'nullable|string|max:10',
            'fssai_license_number'   => 'nullable|string|max:50', // keep only if it's a string field
            'pan_number'             => 'nullable|string|max:20',
            'verification_status'    => 'nullable|in:verify,reject',
            'shop_photo'             => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'food_license_photo'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // ✅ this is correct
        ]);

        if ($request->hasFile('shop_photo')) {
            $validated['shop_photo'] = $request->file('shop_photo')->store('shop_photos', 'public');
        }

        if ($request->hasFile('food_license_photo')) {
            $validated['food_license_photo'] = $request->file('food_license_photo')->store('food_license_photos', 'public');
        }

        $vendor->update($validated);

        // Format image paths with full URLs
        $vendor->shop_photo = $vendor->shop_photo ? asset('storage/' . $vendor->shop_photo) : null;
        $vendor->food_license_photo = $vendor->food_license_photo ? asset('storage/' . $vendor->food_license_photo) : null;

        return response()->json([
            'message' => 'Vendor updated successfully',
            'vendor'  => $vendor,
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'error'   => true,
            'message' => $e->getMessage(),
            'line'    => $e->getLine(),
            'file'    => $e->getFile(),
        ], 500);
    }
}

public function updateRegistration(Request $request)
{
    try {
        $vendor = auth()->user();

        if (!$vendor) {
            return response()->json(['message' => 'Vendor not authenticated'], 401);
        }

        $validated = $request->validate([
            'shop_name'              => 'nullable|string|max:255',
            'owner_name'             => 'nullable|string|max:255',
            'shop_address'           => 'nullable|string|max:255',
            'pin_code'               => 'nullable|string|max:10',
            'fssai_license_number'   => 'nullable|string|max:50',
            'pan_number'             => 'nullable|string|max:20',
            'verification_status'    => 'nullable|in:verify,reject',
            'shop_photo'             => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'food_license_photo'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // ✅ Handle shop photo upload
        if ($request->hasFile('shop_photo')) {
            if (!empty($vendor->shop_photo) && Storage::disk('public')->exists($vendor->shop_photo)) {
                Storage::disk('public')->delete($vendor->shop_photo);
            }
            $validated['shop_photo'] = $request->file('shop_photo')->store('shop_photos', 'public');
        }

        // ✅ Handle food license photo upload
        if ($request->hasFile('food_license_photo')) {
            if (!empty($vendor->food_license_photo) && Storage::disk('public')->exists($vendor->food_license_photo)) {
                Storage::disk('public')->delete($vendor->food_license_photo);
            }
            $validated['food_license_photo'] = $request->file('food_license_photo')->store('food_license_photos', 'public');
        }

        // ✅ Update vendor record
        $vendor->update($validated);

        // ✅ Format asset URLs for response
        $vendor->shop_photo = $vendor->shop_photo ? asset('storage/' . $vendor->shop_photo) : null;
        $vendor->food_license_photo = $vendor->food_license_photo ? asset('storage/' . $vendor->food_license_photo) : null;

        return response()->json([
            'message' => 'Vendor updated successfully',
            'vendor'  => $vendor,
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'error'   => true,
            'message' => $e->getMessage(),
            'line'    => $e->getLine(),
            'file'    => $e->getFile(),
        ], 500);
    }
}



public function availablechangestatus(Request $request)
{
   
        $vendor = auth()->user();

        if (!$vendor) {
            return response()->json(['message' => 'Vendor not authenticated'], 401);
        }

        $validated = $request->validate([
           
            'availability'    => 'nullable|in:available,unavailable',
           
        ]);

        // ✅ Handle shop photo upload
       

        // ✅ Handle food license photo upload
        

        // ✅ Update vendor record
        $vendor->update($validated);

        // ✅ Format asset URLs for response
    
        return response()->json([
            'message' => 'Vendor status updated successfully',
            'vendor'  => $vendor,
        ], 200);

}
// public function Registration(Request $request)
// {
//     $validated = $request->validate([
//     'shop_name' => 'nullable|string',
//         'owner_name' => 'nullable|string',
//         'shop_address' => 'nullable|string',
//         'pin_code' => 'nullable|string',
//         'fssai_license' => 'nullable|string',
//         'food_license' => 'nullable|string',
//         'pan_number' => 'nullable|string',
//         'shop_photo' => 'nullable|string',
//         'food_license_photo' => 'nullable|string',
//     ]);

//     // Create vendor
//     $vendor = VendorRegistration::create($validated);

//     return response()->json([
//         'message' => 'Vendor created successfully',
//         'vendor' => $vendor,
//     ], 201);
// }


    /**
     * Remove the specified resource from storage.
     */
public function getProfile()
{
    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $vendorid = $vendor->id;

    // Check if vendor exists in DB
    $vendorData = VendorRegistration::find($vendorid);

    if (!$vendorData) {
        return response()->json(['error' => 'Vendor not found.'], 404);
    }

    // ✅ Generate asset URLs for image fields
    $vendorData->shop_photo = $vendorData->shop_photo
        ? asset('storage/' . $vendorData->shop_photo)
        : null;

    $vendorData->food_license_photo = $vendorData->food_license_photo
        ? asset('storage/' . $vendorData->food_license_photo)
        : null;

    return response()->json([
        'message' => 'Vendor profile fetched successfully.',
        'vendor' => $vendorData
    ]);
}







     public function logout(Request $request)
{
    $user = $request->user(); // Authenticated user

    // Revoke current access token only
    $user->currentAccessToken()->delete();

    return response()->json([
        'message' => 'Successfully logged out'
    ]);
}

    public function destroy($id)
    {
        $vendor = VendorRegistration::find($id);

        if (!$vendor) {
            return response()->json(['message' => 'Vendor not found'], 404);
        }

        $vendor->delete();

        return response()->json(['message' => 'Vendor deleted successfully']);
    }
}
