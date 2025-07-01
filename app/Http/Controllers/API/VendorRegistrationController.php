<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorRegistration;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class VendorRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
    $vendors = VendorRegistration::with('vendorBankDetail')->get();

return view('freshcut.partner', compact('vendors'));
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
            'shop_name' => 'nullable|string',
            'owner_name' => 'nullable|string',
            'shop_address' => 'nullable|string',
            'pin_code' => 'nullable|string',
            'fssai_license_number' => 'nullable|string',
            'food_license_number' => 'nullable|string',
            'pan_number' => 'nullable|string',
        ]);

        $vendor->update
        ($validated);

        return response()->json([
            'message' => 'Vendor updated successfully',
            'vendor' => $vendor,
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => true,
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile(),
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
