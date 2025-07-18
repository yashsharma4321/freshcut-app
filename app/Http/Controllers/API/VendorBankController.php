<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorBank;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\VendorRegistration;

class VendorBankController extends Controller
{
    
     

 public function store(Request $request)
{
    try {
        $vendor = Auth::user();
        if (!$vendor) {
            return response()->json(['message' => 'Vendor not authenticated'], 401);
        }

        $validated = $request->validate([
            'account_holder_name' => 'required|string|max:255',
            'account_number'      => 'required|string|max:50',
            'ifsc_code'           => 'required|string|max:20',
            'upi_id'              => 'nullable|string|max:100',
        ]);

        $validated['vendor_id'] = $vendor->id;

        $existingBank = VendorBank::where('vendor_id', $vendor->id)->first();

        if ($existingBank) {
            $existingBank->update($validated);
            return response()->json([
                'message' => 'Bank details updated successfully',
                'vendor'  => $existingBank
            ], 200);
        } else {
            $vendorBank = VendorBank::create($validated);
            return response()->json([
                'message' => 'Bank details created successfully',
                'vendor'  => $vendorBank
            ], 201);
        }
    } catch (\Exception $e) {
        return response()->json([
            'error'   => 'Something went wrong',
            'details' => $e->getMessage()
        ], 500);
    }
}


    // View bank details
    public function show()
    {
        $vendor = Auth::user();

        if (!$vendor) {
            return response()->json(['message' => 'Vendor not authenticated'], 401);
        }

        $bank = VendorBank::where('vendor_id', $vendor->id)->first();

        if (!$bank) {
            return response()->json(['message' => 'Bank details not found'], 404);
        }

        return response()->json(['bank_details' => $bank]);
    }


  public function deleteBankDetails()
{
    $vendor = Auth::user();

    if (!$vendor) {
        return response()->json(['message' => 'Vendor not authenticated'], 401);
    }

    $bank = VendorBank::where('vendor_id', $vendor->id)->first();

    if (!$bank) {
        return response()->json(['message' => 'Bank details not found'], 404);
    }

    $bank->delete();

    return response()->json(['message' => 'Bank details deleted successfully'], 200);
}




}
