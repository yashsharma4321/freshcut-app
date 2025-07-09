<?php

namespace App\Http\Controllers\User\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User_Accounts;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;


class UserApiController extends Controller
{
    //
//this is for users
public function toggleStatus(Request $request)
{
    $user = User_Accounts::findOrFail($request->user_id);

    $user->status = $user->status === 'active' ? 'inactive' : 'active';
    $user->save();

    return back()->with('success', 'User status updated.');
}

public function index()
{   
    $users = User_Accounts::orderBy('created_at', 'desc')->paginate(5); // 🔽 latest first

    $totalUsers = User_Accounts::count(); // ✅ total count, not just current page
    $activeUsers = User_Accounts::where('status', 'active')->count();
    $inactiveUsers = User_Accounts::where('status', 'inactive')->count();

    return view('freshcut.users', compact('users', 'totalUsers', 'activeUsers', 'inactiveUsers'));
}



public function store(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'phone_number'   => 'required|string|max:15|unique:user_accounts,phone_number',
            'password'       => 'required|string|min:6|confirmed',
            'referral_code'  => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // ✅ Prepare the data
        $data = $request->all();
        $data['password'] = Hash::make($request->password);

        // ✅ Generate unique short user code
        do {
            $data['user_code'] = 'USR-' . strtoupper(Str::random(6));
        } while (User_Accounts::where('user_code', $data['user_code'])->exists());

        // ✅ Create user
        $user = User_Accounts::create($data);

        return response()->json(['message' => 'User registered successfully', 'user' => $user], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Something went wrong. Please try again later.',
            'error'   => $e->getMessage()
        ], 500);
    }
}



public function login(Request $request)
{
    $request->validate([
        'phone_number' => 'required',
        'password' => 'required',
    ]);

    $vendor = User_Accounts::where('phone_number', $request->phone_number)->first();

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
 
}
