<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Riderbank;
use App\Models\RiderApiController;


class RiderBankController extends Controller
{
   public function store(Request $request)
{
    try {
        $rider = Auth::user();

        if (!$rider) {
            return response()->json(['message' => 'Rider not authenticated'], 401);
        }

        // ✅ Check if rider is verified
        if ($rider->verify_status !== 'verify') {
            return response()->json(['message' => 'Rider is not verified. Please verify OTP first.'], 403);
        }

        $validated = $request->validate([
            'bank_name'             => 'required|string|max:255',
            'account_holder_name'   => 'required|string|max:255',
            'account_number'        => 'required|string|max:50',
            'ifsc_code'             => 'required|string|max:20',
            'upi_id'                => 'nullable|string|max:100',
        ]);

        $validated['rider_id'] = $rider->id;

        $riderBank = Riderbank::create($validated);

        return response()->json([
            'message' => 'Bank details registered successfully',
            'rider'   => $riderBank
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'error'   => 'Something went wrong',
            'details' => $e->getMessage()
        ], 500);
    }
}

}
