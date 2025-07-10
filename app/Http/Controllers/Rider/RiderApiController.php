<?php

namespace App\Http\Controllers\Rider;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RiderRegistration;
use App\Models\Order;
use App\Models\order_status_log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class RiderApiController extends Controller
{public function toggleStatus(Request $request, $id)
{
    $rider = RiderRegistration::findOrFail($id);

    // Toggle the status
    $rider->status = $rider->status === 'active' ? 'inactive' : 'active';
    $rider->save();

    return redirect()->back()->with('success', 'Rider status updated successfully!');
}





//for accepting order
public function acceptOrder($orderId)
{
    $rider = auth()->user(); // rider logged in

    if (!$rider) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    // Find the order assigned to this rider
    
    $order = Order::where('id', $orderId)
        ->where('rider_id', $rider->id)
        // ->where('status', 'vendor_accepted')
        ->first();

    if (!$order) {
        return response()->json(['error' => 'Order not found or not assigned to you'], 404);
    }

    // Update order status
    $order->status = 'rider_accepted'; // or 'in_transit'
    $order->save();
    

   
   
    return response()->json([
        'message' => 'Order accepted by rider',
        'order_id' => $order->id,
    ]);
}

//for order pick 

public function pickupOrder($orderId)
{    
    // return "hello";

    $rider = auth()->user(); // rider logged in
    if (!$rider) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $order = Order::where('id', $orderId)
        ->where('rider_id', $rider->id)
        ->where('status', 'rider_accepted')
        ->first();

    if (!$order) {
        return response()->json(['error' => 'Order not found or unauthorized'], 404);
    }

    $order->status = 'order_picked';
    $order->save();

    return response()->json([
        'message' => 'Order marked as picked successfully.',
        'order_id' => $order->id
    ]);
}

//deliver order

public function deliverOrder($orderId)
{
    $rider = auth()->user(); // rider logged in

    if (!$rider) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $order = Order::where('id', $orderId)
        ->where('rider_id', $rider->id)
        // ->where('status', 'order_picked')
        ->first();

    if (!$order) {
        return response()->json(['error' => 'Order not found or unauthorized'], 404);
    }

    // Update status to delivered
    $order->status = 'delivered';
    $order->save();

    // (Optional) Log status change
    $riderdeliver = $rider->orders_delivered;
 
    $riderdeliver =$riderdeliver + 1;

    $rider->orders_delivered = $riderdeliver;
    $rider->availability = 'available';

    $rider->save();
    return response()->json([
        'message' => 'Order marked as delivered successfully.',
        'order_id' => $order->id
    ]);
}


   public function index()
{
    $rider = RiderRegistration::with('riderBankDetail')
                ->orderBy('created_at', 'desc') // 🔽 latest riders first
                ->paginate(10);

    $totalRiders = RiderRegistration::count();

    $totalDeliveries = Order::whereNotNull('rider_id')->count();

    $todayDeliveries = Order::whereNotNull('rider_id')
        ->whereDate('created_at', Carbon::today())
        ->count();

    $pendingDeliveries = Order::where('status', 'pending')
      
        ->count();

    $deliveredOrders = Order::where('status', 'delivered')
        ->whereNotNull('rider_id')
        ->count();

// return response()->json($rider, 200, [], JSON_PRETTY_PRINT);
    return view('freshcut.rider', compact(
        'rider',
        'totalRiders',
        'totalDeliveries',
        'todayDeliveries',
        'pendingDeliveries',
        'deliveredOrders'
    ));
}


public function login(Request $request)
{
    $request->validate([
        'phone_number' => 'required',
        'password' => 'required',
    ]);

    $vendor = RiderRegistration::where('phone_number', $request->phone_number)->first();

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


public function updateLocation(Request $request)
{
    $request->validate([
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'availability' => 'required|in:available,unavailable'
    ]);

    $rider = auth()->user(); // assuming rider uses sanctum
    $rider->update([
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'availability' => $request->availability
    ]);

    return response()->json(['message' => 'Location updated successfully']);
}


   public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'first_name'             => 'required|string|max:100',
        'last_name'              => 'required|string|max:100',
        'phone_number'           => 'required|string|max:15|unique:rider_registration,phone_number',
        'password'               => 'required|string|min:6|confirmed',
        'email'                  => 'nullable|email|unique:rider_registration,email',

        'date_of_birth'          => 'nullable|date',
        'address'                => 'nullable|string',
        'pincode'                => 'nullable|string|max:10',
        'pan_number'             => 'nullable|string|max:20',
        'driving_licence_number' => 'nullable|string|max:50',
        'driving_licence_photo'  => 'nullable|string',
        'profile_photo'          => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $data = $request->all();
    $data['password'] = Hash::make($request->password);

    // ✅ Generate unique rider_code before creation
    do {
        $data['rider_code'] = 'RIDER-' . strtoupper(Str::random(6));
    } while (RiderRegistration::where('rider_code', $data['rider_code'])->exists());

    // Create with rider_code directly
    $rider = RiderRegistration::create($data);

    return response()->json([
        'message' => 'Rider registered successfully',
        'rider'   => $rider
    ], 201);
}



     public function Registration(Request $request)
{
    try {
        $vendor = auth()->user();

        if (!$vendor) {
            return response()->json(['message' => 'Vendor not authenticated'], 401);
        }

        $validated = $request->validate([
            'email'                  => 'nullable|email|unique:rider_registration,email,' . $vendor->id,
            'referral_code'          => 'nullable|string|max:50',
            'date_of_birth'          => 'nullable|date',
            'address'                => 'nullable|string',
            'pincode'                => 'nullable|string|max:10',
            'pan_number'             => 'nullable|string|max:20',
            'driving_licence_number' => 'nullable|string|max:50',
            'driving_licence_photo'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'profile_photo'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle file uploads
        if ($request->hasFile('driving_licence_photo')) {
            $validated['driving_licence_photo'] = $request->file('driving_licence_photo')->store('rider/licences', 'public');
        }

        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo'] = $request->file('profile_photo')->store('rider/profiles', 'public');
        }

        // Update vendor record
        $vendor->update($validated);

        return response()->json([
            'message' => 'Vendor updated successfully',
            'vendor' => $vendor,
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'error' => true,
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile(),
        ], 500);
    }
}


}
