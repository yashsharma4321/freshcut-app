<?php

namespace App\Http\Controllers\User\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User_Accounts;
use App\Models\User_address;
use App\Models\Order;
use App\Models\Transaction;

use App\Models\OrderItem;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;


class UserApiController extends Controller
{
    //
//this is for users

public function myorder(Request $request)
{
    $authUser = auth()->user();

    if (!$authUser) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    // Load orders with order_items
    $userWithOrders = $authUser->load([
        'myorder.order_items' // eager loading nested relation
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Orders fetched successfully',
        'data' => $userWithOrders
    ]);
}


public function toggleStatus(Request $request)
{
    $user = User_Accounts::findOrFail($request->user_id);

    $user->status = $user->status === 'active' ? 'inactive' : 'active';
    $user->save();

    return back()->with('success', 'User status updated.');
}

public function index()
{   
    $users = User_Accounts::with('address','myorder.order_items','mycart.product','transaction.order.order_items.product')
    ->orderBy('created_at', 'desc')
    ->paginate(30);
 // ðŸ”½ latest first

    // return $users;
    $totalUsers = User_Accounts::count(); // âœ… total count, not just current page
    $activeUsers = User_Accounts::where('status', 'active')->count();
    $inactiveUsers = User_Accounts::where('status', 'inactive')->count();
    // return $users;
    // return $users;
    return view('freshcut.users', compact('users', 'totalUsers', 'activeUsers', 'inactiveUsers'));
}




public function sendResetOtp(Request $request)
{
    $request->validate([
        'phone_number' => 'required|exists:user_accounts,phone_number',
    ]);

    $user = User_Accounts::where('phone_number', $request->phone_number)->first();

    $otp = rand(1000, 9999);

    $user->otp = $otp;
    $user->save();

    // 🔑 Create temporary token for OTP verification and password reset
    $token = $user->createToken('reset-token')->plainTextToken;

    return response()->json([
        'message' => 'OTP sent successfully',
        // 'otp' => $otp, // for testing only
        'token' => $token,
        'otp'=> $otp,
    ]);
}

public function verifyResetOtp(Request $request)
{   
    
    $authUser = auth()->user();

    if (!$authUser) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    $request->validate([
        'otp' => 'required|digits:4',
    ]);

    $user = $request->user(); // Token-based

    if (!$user || (int)$user->otp !== (int)$request->otp) {
        return response()->json(['message' => 'Invalid OTP'], 422);
    }

    $user->otp = null;
    $user->save();

    return response()->json(['message' => 'OTP verified']);
}


public function resetPassword(Request $request)
{
    $request->validate([
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = $request->user();

    if (!$user || $user->verify_status !== 'verified') {
        return response()->json(['message' => 'OTP not verified'], 403);
    }

    $user->password = Hash::make($request->password);
    // Optional: mark as pending again
    $user->save();

    // 🧹 Revoke token after password reset
    $user->tokens()->delete();

    return response()->json(['message' => 'Password reset successful']);
}






public function verifyOtp(Request $request)
{
    $validator = Validator::make($request->all(), [
        'otp' => 'required|digits:4',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $user = $request->user();

    if (!$user || (int)$user->otp !== (int)$request->otp) {
        return response()->json(['message' => 'Invalid OTP'], 422);
    }

    // ✅ OTP is correct — mark user as active and clear OTP
    $user->otp = null;
    $user->verify_status = 'verified';
     // optional
    $user->save();

    return response()->json(['message' => 'OTP verified successfully']);
}




public function store(Request $request)
{
    try {
        // 🔍 Step 1: Validate input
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

        // 🔐 Step 2: Prepare user data
        $data = $request->all();
        $data['password'] = Hash::make($request->password);
        $data['verify_status'] = 'pending'; // 👈 Add this before creating user

        // 🆔 Step 3: Generate unique user_code
        do {
            $data['user_code'] = 'USR-' . strtoupper(Str::random(6));
        } while (User_Accounts::where('user_code', $data['user_code'])->exists());

        // 🔢 Step 4: Generate OTP
        $data['otp'] = rand(1000, 9999); // 4-digit OTP
        

        // 🔄 Step 5: Create user
        $user = User_Accounts::create($data);

        // 🔑 Step 6: Create auth token (Sanctum)
        $token = $user->createToken('auth-token')->plainTextToken;

        // 📦 Step 7: Return success response
        return response()->json([
            'message' => 'User registered successfully',
            'user'    => $user,
            'token'   => $token
        ], 201);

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


public function getProfile(Request $request)
{
    // Get the authenticated user
    $authUser = auth()->user();

    // If no authenticated user, return error response
    if (!$authUser) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    // Retrieve fresh data from the database (user_accounts table)
    $userData = User_Accounts :: find($authUser->id);

    // If user not found in DB (very rare), handle it gracefully
    if (!$userData) {
        return response()->json([
            'success' => false,
            'message' => 'User not found'
        ], 404);
    }

    // Return a success response with user data
    return response()->json([
        'success' => true,
        'data' => $userData
    ]);
}

public function getuseraddress()
{
    $authUser = auth()->user();

    if (!$authUser) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    // Fetch addresses using the hasMany relationship
    $addresses = $authUser->addressuser()->get();

    return response()->json([
        'success' => true,
        'message' => 'Addresses fetched successfully',
        'data' => $addresses
    ], 200);
}


public function logout(Request $request)
{
    // Get authenticated user
    $authUser = auth()->user();

    // If no authenticated user, return error response
    if (!$authUser) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }
    $user = $request->user();

    // Revoke current access token
    $user->currentAccessToken()->delete();

    return response()->json([
        'message' => 'Logged out successfully'
    ]);
}


public function updateProfile(Request $request)
{
    $authUser = auth()->user();

    if (!$authUser) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    // Manually validate the request
    $validator = Validator::make($request->all(), [
        'first_name' => 'required|string|max:100',
        'last_name'  => 'required|string|max:100',
    ]);

    // Handle validation failure
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors'  => $validator->errors()
        ], 422);
    }

    // Get validated data
    $validated = $validator->validated();

    // Update user data
    $authUser->first_name = $validated['first_name'];
    $authUser->last_name  = $validated['last_name'];
    $authUser->save();

    return response()->json([
        'success' => true,
        'message' => 'Profile updated successfully',
        'data'    => $authUser
    ]);
}

 
}
