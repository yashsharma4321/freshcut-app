<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RiderRegistration;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class RiderApiController extends Controller
{


    public function index()
{
    $rider = RiderRegistration::with('riderBankDetail')->paginate(5); // 10 per page
    return view('freshcut.rider', compact('rider'));
}


public function login(Request $request)
{
    $request->validate([
        'phone_number' => 'required',
        'password' => 'required',
    ]);

    $vendor = RiderRegistration::where('phone_number', $request->phone_number)->first();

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


public function updateLocation(Request $request)
{
    $request->validate([
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'availability' => 'required|in:available,unavailable'
    ]);

    $rider = auth()->user(); // assuming rider uses sanctum
    $rider->update([
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'availability' => $request->availability
    ]);

    return response()->json(['message' => 'Location updated successfully']);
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
            'driving_licence_photo'  => 'nullable|string', // handle upload if needed
            'profile_photo'          => 'nullable|string', // handle upload if needed
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();
        $data['password'] = Hash::make($request->password);

        $rider = RiderRegistration::create($data);

        return response()->json([
            'message' => 'Rider registered successfully',
            'rider'   => $rider
        ], 201);
    }



     public function Registration(Request $request)
{
    try {
        $vendor = auth()->user();

        if (!$vendor) {
            return response()->json(['message' => 'Vendor not authenticated'], 401);
        }

        $validated = $request->validate([
            'email'                  => 'nullable|email|unique:rider_registration,email,' . $vendor->id,
            'referral_code'          => 'nullable|string|max:50',
            'date_of_birth'          => 'nullable|date',
            'address'                => 'nullable|string',
            'pincode'                => 'nullable|string|max:10',
            'pan_number'             => 'nullable|string|max:20',
            'driving_licence_number' => 'nullable|string|max:50',
            'driving_licence_photo'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'profile_photo'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle file uploads
        if ($request->hasFile('driving_licence_photo')) {
            $validated['driving_licence_photo'] = $request->file('driving_licence_photo')->store('rider/licences', 'public');
        }

        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo'] = $request->file('profile_photo')->store('rider/profiles', 'public');
        }

        // Update vendor record
        $vendor->update($validated);

        return response()->json([
            'message' => 'Vendor updated successfully',
            'vendor' => $vendor,
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'error' => true,
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile(),
        ], 500);
    }
}


}
