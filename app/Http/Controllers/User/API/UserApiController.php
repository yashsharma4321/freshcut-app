<?php

namespace App\Http\Controllers\User\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User_Accounts;
use Illuminate\Support\Str;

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
    $users = User_Accounts::orderBy('created_at', 'desc')->paginate(5); // ðŸ”½ latest first

    $totalUsers = User_Accounts::count(); // âœ… total count, not just current page
    $activeUsers = User_Accounts::where('status', 'active')->count();
    $inactiveUsers = User_Accounts::where('status', 'inactive')->count();

    return view('freshcut.users', compact('users', 'totalUsers', 'activeUsers', 'inactiveUsers'));
}


public function sendOtp(Request $request)
{
    $validator = Validator::make($request->all(), [
        'phone_number' => 'required|exists:user_accounts,phone_number',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $otp = rand(100000, 999999);

    $user = User_Accounts::where('phone_number', $request->phone_number)->first();
    $user->otp = $otp;
    $user->otp_expires_at = now()->addMinutes(5);
    $user->save();

    // Send OTP via SMS provider
    // Example: SmsService::send($user->phone_number, "Your OTP is $otp");

    return response()->json(['message' => 'OTP sent successfully']);
}

public function verifyOtp(Request $request)
{
    $validator = Validator::make($request->all(), [
        'phone_number' => 'required',
        'otp' => 'required|digits:6',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $user = User_Accounts::where('phone_number', $request->phone_number)->first();

    if (!$user || $user->otp !== $request->otp || now()->gt($user->otp_expires_at)) {
        return response()->json(['message' => 'Invalid or expired OTP'], 422);
    }

    return response()->json(['message' => 'OTP verified successfully']);
}


public function resetPassword(Request $request)
{
    $validator = Validator::make($request->all(), [
        'phone_number' => 'required',
        'otp'          => 'required|digits:6',
        'password'     => 'required|string|min:6|confirmed',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $user = UserAccount::where('phone_number', $request->phone_number)->first();

    if (!$user || $user->otp !== $request->otp || now()->gt($user->otp_expires_at)) {
        return response()->json(['message' => 'Invalid or expired OTP'], 422);
    }

    $user->password = Hash::make($request->password);
    $user->otp = null;
    $user->otp_expires_at = null;
    $user->save();

    return response()->json(['message' => 'Password reset successfully']);
}

public function store(Request $request)
{
    try {
        // ✅ Validate input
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

        // ✅ Prepare user data
        $data = $request->all();
        $data['password'] = Hash::make($request->password);

        // ✅ Generate unique user code
        do {
            $data['user_code'] = 'USR-' . strtoupper(Str::random(6));
        } while (User_Accounts::where('user_code', $data['user_code'])->exists());

        // ✅ Generate OTP and expiry
        $data['otp'] = rand(1000, 9999); // 6-digit OTP
        $data['otp_expires_at'] = now()->addMinutes(5); // optional expiry logic

        // ✅ Create user
        $user = User_Accounts::create($data);

        return response()->json([
            'message' => 'User registered successfully',
            'user'    => $user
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
