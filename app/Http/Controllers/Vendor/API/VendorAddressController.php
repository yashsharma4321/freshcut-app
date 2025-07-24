<?php

namespace App\Http\Controllers\Vendor\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorAddress;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class VendorAddressController extends Controller
{
    // 🟢 Store or update vendor address
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'address_line' => 'required|string|max:255',
            'pin_code'     => 'nullable|string|max:10',
            'latitude'     => 'required|numeric',
            'longitude'    => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        $vendorId = Auth::id(); // get authenticated vendor/user ID

        $address = VendorAddress::updateOrCreate(
            ['vendor_id' => $vendorId],
            $validator->validated()
        );

        return response()->json([
            'message' => 'Address saved successfully.',
            'address' => $address,
        ]);
    }

    // 🔵 Show current vendor address
    public function show()
    {
        $vendorId = Auth::id();

        $address = VendorAddress::where('vendor_id', $vendorId)->first();

        if (!$address) {
            return response()->json(['message' => 'Address not found.'], 404);
        }

        return response()->json(['address' => $address]);
    }

    // 🔴 Delete vendor address
    public function destroy()
    {
        $vendorId = Auth::id(); 

        $deleted = VendorAddress::where('vendor_id', $vendorId)->delete();

        return response()->json([
            'message' => $deleted ? 'Address deleted successfully.' : 'No address to delete.',
        ]);
    }
}
