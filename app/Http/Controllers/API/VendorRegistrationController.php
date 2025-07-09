<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorRegistration;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\RiderRegistration;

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
    $latitude = $vendor->latitude;
    $longitude = $vendor->longitude;

    // ✅ Find nearest available rider within 4 KM of vendor
    // Dump and die BEFORE the query

$nearestRider = DB::table('rider_registration')
    ->select('id', 'latitude', 'longitude')
    ->selectRaw(
        "(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance",
        [$latitude, $longitude, $latitude]
    )
    ->where('status', 'active')
    ->where('availability', 'available')
    ->whereNotNull('latitude')
    ->whereNotNull('longitude')
    ->having('distance', '<=',40)

    ->orderBy('distance')
    ->first();

         // Check karo yeh values proper hain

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


public function index()
{
    $vendors = VendorRegistration::with(['vendorBankDetail', 'orders'])
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    $orders = Order::with(['vendor', 'user', 'rider','items'])
        ->orderBy('created_at', 'desc')
        ->get();

    $totalOrders = $orders->count();

    return view('freshcut.partner', compact('vendors', 'orders', 'totalOrders'));
}


public function updateLocation(Request $request)
{
    $validator = Validator::make($request->all(), [
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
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

    $vendor->latitude = $request->latitude;
    $vendor->longitude = $request->longitude;
    $vendor->save();

    return response()->json([
        'message' => 'Vendor location updated successfully',
        'data' => [
            'latitude' => $vendor->latitude,
            'longitude' => $vendor->longitude,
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

    if (!$vendor || ! Hash::check($request->password, $vendor->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $token = $vendor->createToken('vendor-token')->plainTextToken;

    return response()->json([
        'message' => 'Login successful',
        'token' => $token,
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
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'phone_number' => 'required|string|max:15|unique:vendor_registration,phone_number',
            'password' => 'required|string|min:6|confirmed',
            // nullable fields
            'shop_name' => 'nullable|string',
            'owner_name' => 'nullable|string',
            'shop_address' => 'nullable|string',
            'pin_code' => 'nullable|string',
            'fssai_license' => 'nullable|string',
            'food_license' => 'nullable|string',
            'pan_number' => 'nullable|string',
            'shop_photo' => 'nullable|string',
            'food_license_photo' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();
        $data['password'] = Hash::make($request->password); // secure password

        $vendor = VendorRegistration::create($data);

        return response()->json(['message' => 'Vendor registered successfully', 'vendor' => $vendor], 201);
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
            'fssai_license_number'   => 'nullable|string|max:50',
            'food_license_number'    => 'nullable|string|max:50',
            'pan_number'             => 'nullable|string|max:20',
            'verification_status'    => 'required|in:verify,reject',
            'shop_photo'             => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'fssai_license_photo'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'food_license_photo'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('shop_photo')) {
            $validated['shop_photo'] = $request->file('shop_photo')->store('shop_photos', 'public');
        }

        if ($request->hasFile('fssai_license_photo')) {
            $validated['fssai_license_photo'] = $request->file('fssai_license_photo')->store('fssai_photos', 'public');
        }

        if ($request->hasFile('food_license_photo')) {
            $validated['food_license_photo'] = $request->file('food_license_photo')->store('food_license_photos', 'public');
        }

        $vendor->update($validated);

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
