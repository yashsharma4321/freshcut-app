<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class VendorController extends Controller
{
    // List all vendors as JSON (API)
    public function index()
    {
        $vendors = Vendor::all();
        return response()->json($vendors);
    }

    // Show vendors in Blade view
    public function showVendors()
    {
        $vendors = Vendor::all();  // get all vendors from DB
        return view('freshcut.partner', compact('vendors'));
    }

    // Store a new vendor
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'     => 'nullable|exists:users,id',
            'contact'     => 'required|string|unique:vendors',
            'store_name'  => 'required|string|max:255',
            'password'    => 'required|string|min:6',
            'location'    => 'nullable|string',
            'status'      => 'in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $vendor = Vendor::create([
            'user_id'     => $request->user_id,
            'contact'     => $request->contact,
            'store_name'  => $request->store_name,
            'password'    => Hash::make($request->password),
            'location'    => $request->location,
            'status'      => $request->status ?? 'active'
        ]);

        return response()->json(['message' => 'Vendor created successfully', 'vendor' => $vendor], 201);
    }

    // Show a single vendor
    public function show($id)
    {
        $vendor = Vendor::find($id);
        if (!$vendor) {
            return response()->json(['message' => 'Vendor not found'], 404);
        }
        return response()->json($vendor);
    }

    // Update vendor
    public function update(Request $request, $id)
    {
        $vendor = Vendor::find($id);
        if (!$vendor) {
            return response()->json(['message' => 'Vendor not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'user_id'     => 'nullable|exists:users,id',
            'contact'     => 'sometimes|string|unique:vendors,contact,' . $vendor->id,
            'store_name'  => 'sometimes|string|max:255',
            'password'    => 'sometimes|string|min:6',
            'location'    => 'nullable|string',
            'status'      => 'in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->has('user_id')) {
            $vendor->user_id = $request->user_id;
        }
        if ($request->has('contact')) {
            $vendor->contact = $request->contact;
        }
        if ($request->has('store_name')) {
            $vendor->store_name = $request->store_name;
        }
        if ($request->has('password')) {
            $vendor->password = Hash::make($request->password);
        }
        if ($request->has('location')) {
            $vendor->location = $request->location;
        }
        if ($request->has('status')) {
            $vendor->status = $request->status;
        }

        $vendor->save();

        return response()->json(['message' => 'Vendor updated successfully', 'vendor' => $vendor]);
    }

    // Delete vendor
    public function destroy($id)
    {
        $vendor = Vendor::find($id);
        if (!$vendor) {
            return response()->json(['message' => 'Vendor not found'], 404);
        }

        $vendor->delete();
        return response()->json(['message' => 'Vendor deleted successfully']);
    }
}
