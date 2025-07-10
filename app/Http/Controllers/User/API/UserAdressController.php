<?php

namespace App\Http\Controllers\User\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User_address;
use Illuminate\Support\Facades\Validator;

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
        'address_line' => 'required|string|max:255',
        'city'         => 'required|string|max:100',
        'state'        => 'nullable|string|max:100',
        'postal_code'  => 'nullable|string|max:20',
        'country'      => 'nullable|string|max:100',
        'latitude'     => 'nullable|numeric',
        'longitude'    => 'nullable|numeric',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $data = $validator->validated();
    $data['user_id'] = $authUser->id;

    // Store or update the address
    $address = User_addresses::updateOrCreate(
        ['user_id' => $authUser->id],
        $data
    );

    return response()->json([
        'success' => true,
        'message' => 'Address saved successfully',
        'address' => $address
    ]);
}

}
