<?php

namespace App\Http\Controllers\API;
use App\Models\Role;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;  // <-- Add this

class UserController extends Controller
{
    // GET /


    
   public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->intended('/'); // Redirect to intended page or '/'
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->withInput();
}


public function logout(Request $request){

 Auth::logout();
$request->session()->invalidate();
$request->session()->regenerateToken();
return redirect('/login');

    
}


 public function showall()
{
    $user = User::where('role', '!=', 'super admin')->get(); // ✅ Simple query
$roles = Role::where('name', '!=', 'super admin')->get(['id', 'name', 'permissions']);
return view('freshcut.mangeadmin', compact('user', 'roles'));

}


    public function index()
    {
        if (!Auth::check()) {
            // ❌ User not logged in
            return redirect('/login')->withErrors(['email' => 'Please login first.']);
        }

        // ✅ User is authenticated
        return view('freshcut.index');
    }

    // POST /api/create-user
    public function createUser(Request $request)
    {
        // Validate incoming data
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role'=> 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Create user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'User created successfully',
            'user'    => $user
        ]);
    }
}
