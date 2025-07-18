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


}
