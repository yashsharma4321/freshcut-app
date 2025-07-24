<?php

namespace App\Http\Controllers\User\API;
use Illuminate\Support\Facades\Validator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User_address;
use App\Models\User_Accounts;

class UserAdressController extends Controller
{
    //
 public function storeAddress(Request $request)
{
    $authUser = auth()->user();
    if (!$authUser) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $validator = Validator::make($request->all(), [
        'house_no'              => 'nullable|string|max:50',
        'floor'                 => 'nullable|string|max:50',
        'landmark'              => 'nullable|string|max:255',
        'label'                 => 'nullable|in:home,work,other',
        'receiver_phone_number' => 'nullable|string|max:15',

        'address_line' => 'nullable|string|max:255',
        'city'         => 'nullable|string|max:100',
        'state'        => 'nullable|string|max:100',
        'postal_code'  => 'nullable|string|max:20',
        'country'      => 'nullable|string|max:100',
        'latitude'     => 'nullable|numeric',
        'longitude'    => 'nullable|numeric',

        // Optional: allow status to be set (defaults to active if not provided)
        'status'       => 'nullable|in:active,inactive',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $data = $validator->validated();
    $data['user_id'] = $authUser->id;

    // ✅ Make current active addresses inactive for this user
    User_address::where('user_id', $authUser->id)->update(['status' => 'inactive']);

    // ✅ Set the new address as active by default if not specified
    $data['status'] = $data['status'] ?? 'active';

    // ✅ Save the new address (can be multiple, only 1 active)
    $address = User_address::create($data);

    return response()->json([
        'success' => true,
        'message' => 'Address saved successfully',
        'address' => $address
    ]);
}

public function updateAddress(Request $request, $id)
{
    $authUser = auth()->user();

    if (!$authUser) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    // Validate input
    $validator = Validator::make($request->all(), [
        'house_no'              => 'nullable|string|max:50',
        'floor'                 => 'nullable|string|max:50',
        'landmark'             => 'nullable|string|max:255',
        'label'                => 'nullable|in:home,work,other',
        'receiver_phone_number' => 'nullable|string|max:15',
        'address_line'         => 'nullable|string|max:255',
        'city'                 => 'nullable|string|max:100',
        'state'                => 'nullable|string|max:100',
        'postal_code'          => 'nullable|string|max:20',
        'country'              => 'nullable|string|max:100',
        'latitude'             => 'nullable|numeric',
        'longitude'            => 'nullable|numeric',
        'status'               => 'nullable|in:active,inactive',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    // Find the address
    $address = User_address::where('id', $id)
        ->where('user_id', $authUser->id)
        ->first();

    if (!$address) {
        return response()->json(['message' => 'Address not found'], 404);
    }

    $data = $validator->validated();

    // Optional: If status is active, deactivate others
    if (isset($data['status']) && $data['status'] === 'active') {
        User_address::where('user_id', $authUser->id)
            ->where('id', '!=', $id)
            ->update(['status' => 'inactive']);
    }

    // Update the address
    $address->update($data);

    return response()->json([
        'success' => true,
        'message' => 'Address updated successfully',
        'address' => $address
    ]);
}



public function activateAddress($id)
{
    $authUser = auth()->user();

    if (!$authUser) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    // 🔍 Find address belonging to current user
    $address = User_address::where('id', $id)
        ->where('user_id', $authUser->id)
        ->first();

    if (!$address) {
        return response()->json(['message' => 'Address not found'], 404);
    }

    // ❌ Deactivate all addresses for this user
    User_address::where('user_id', $authUser->id)->update(['status' => 'inactive']);

    // ✅ Activate the selected one
    $address->status = 'active';
    $address->save();

    return response()->json([
        'success' => true,
        'message' => 'Address activated successfully',
        'address' => $address,
    ]);
}


public function deleteAddress($id)
{
    $authUser = auth()->user();

    if (!$authUser) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $address = User_address::where('id', $id)
        ->where('user_id', $authUser->id)
        ->first();

    if (!$address) {
        return response()->json(['message' => 'Address not found'], 404);
    }

    $address->delete();

    return response()->json([
        'success' => true,
        'message' => 'Address deleted successfully'
    ]);
}


}
