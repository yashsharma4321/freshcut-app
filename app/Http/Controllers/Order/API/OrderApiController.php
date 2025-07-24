<?php

namespace App\Http\Controllers\Order\API;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RiderRegistration;

use App\Models\VendorRegistration;
use App\Models\VendorWallet;
use App\Models\VendorEarning;
use Illuminate\Support\Facades\Validator;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Products;
use Illuminate\Support\Facades\Auth;

class OrderApiController extends Controller
{
   public function store(Request $request)
{
    try {
        $user = auth()->user();
        $userId = $user->id;
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // ✅ Validate payment status
        $validator = Validator::make($request->all(), [
            'payment_status' => 'nullable|in:online,cash_on_delivery'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();
        $paymentStatus = $validated['payment_status'] ?? 'cash_on_delivery';

        // ✅ Get user's address
        $address = \App\Models\User_address::where('user_id', $user->id)->first();
        if (!$address || !$address->latitude || !$address->longitude) {
            return response()->json(['error' => 'User address not found or incomplete'], 404);
        }

        // ✅ Fetch cart items
        $cartItems = \App\Models\CartItem::with('product')->where('user_id', $user->id)->get();
        if ($cartItems->isEmpty()) {
            return response()->json(['error' => 'No items in cart'], 400);
        }

        // ✅ Find nearest vendor
        $nearestVendor = DB::table('vendor_addresses')
            ->select('vendor_id', 'latitude', 'longitude')
            ->selectRaw(
                '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
                [$address->latitude, $address->longitude, $address->latitude]
            )
            ->having('distance', '<=', 40)
            ->orderBy('distance')
            ->first();

        if (!$nearestVendor) {
            return response()->json(['error' => 'No vendor available within 40 km.'], 404);
        }

        // ✅ Calculate delivery charge
        $distance = $nearestVendor->distance;
        $perKmCharge = 5;
        $rawDeliveryCharge = ceil($distance) * $perKmCharge;
        $deliveryCharge = max(20, min($rawDeliveryCharge, 200));

        // ✅ Inventory check before placing order
        foreach ($cartItems as $item) {
            $inventory = \App\Models\VendorInventory::where('vendor_id', $nearestVendor->vendor_id)
                ->where('product_id', $item->product_id)
                ->first();

            if (!$inventory || $inventory->stock_quantity < $item->quantity) {
                return response()->json([
                    'error' => 'Insufficient stock for product: ' . $item->product->product_name,
                    'product_id' => $item->product_id,
                    'available_stock' => $inventory->stock_quantity ?? 0
                ], 400);
            }
        }

        // ✅ Calculate total, admin, and vendor amounts
        $totalAmount = 0;
        $adminAmount = 0;

        foreach ($cartItems as $item) {
            $price = $item->product->selling_price;
            $qty = $item->quantity;

            $totalAmount += $price * $qty;
            $adminAmount += ($price * 0.10) * $qty; // 10% of each product × quantity
        }

        $totalAmount += $deliveryCharge;

        $vendorAmount = $totalAmount - $adminAmount;

        $vendorId = $nearestVendor->vendor_id;

       
        $balancevend = VendorWallet::where('vendor_id', $vendorId)->value('balance') ?? 0;

        $balancevend = ($balancevend ?? 0) + $vendorAmount;


        

        $vendorwallet = VendorWallet::updateOrCreate(
    ['vendor_id' => $vendorId], // 🔍 Match condition
    [
        'balance'      => $balancevend, // ✅ Updated values
        'total_earned' => $balancevend
    ]
);


  




    $order_code =     'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        // ✅ Create order
        $order = \App\Models\Order::create([
            'user_id'         => $user->id,
            'vendor_id'       => $nearestVendor->vendor_id,
            'total_amount'    => $totalAmount,
            'delivery_charge' => $deliveryCharge,
            'admin_amount'    => $adminAmount,
            'vendor_amount'   => $vendorAmount,
            'status'          => 'pending',
            'location'        => $address->address_line ?? null,
            'latitude'        => $address->latitude,
            'longitude'       => $address->longitude,
            'order_code'      => $order_code,
            'payment_status'  => $paymentStatus
        ]);

          
        // ✅ Create order items and reduce inventory
        foreach ($cartItems as $item) {
            \App\Models\OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->selling_price,
            ]);

            $inventory = \App\Models\VendorInventory::where('vendor_id', $order->vendor_id)
                ->where('product_id', $item->product_id)
                ->first();

            if ($inventory) {
                $inventory->stock_quantity -= $item->quantity;
                $inventory->stock_quantity = max(0, $inventory->stock_quantity);
                $inventory->save();
            }
        }

        // ✅ Clear user's cart
        \App\Models\CartItem::where('user_id', $user->id)->delete();

        // ✅ Response
        return response()->json([
            'message'         => 'Order placed successfully!',
            'order_id'        => $order->id,
            'vendor_id'       => $nearestVendor->vendor_id,
            'user_id'         => $user->id,
            'delivery_charge' => $deliveryCharge,
            'distance_km'     => round($distance, 2),
            'admin_amount'    => $adminAmount,
            'vendor_amount'   => $vendorAmount,
            'total_amount'    => $totalAmount,
        ], 201);

    } catch (\Throwable $e) {
        \Log::error('Order Store Error: ' . $e->getMessage());
        return response()->json([
            'error'   => 'Something went wrong.',
            'details' => $e->getMessage(),
        ], 500);
    }
}


public function showAllOrders()
{
    $today = Carbon::today();

    $orders = \App\Models\Order::with(['vendor', 'rider', 'user'])
                ->orderBy('created_at', 'desc')
                ->paginate(25);

    $todayOrdersCount = \App\Models\Order::whereDate('created_at', $today)->count();
    $pendingCount = \App\Models\Order::where('status', 'pending')->count();
    $deliveredCount = \App\Models\Order::where('status', 'delivered')->count();
    $cancelledCount = \App\Models\Order::where('status', 'cancelled')->count();

    return view('freshcut.order', compact(
        'orders',
        'todayOrdersCount',
        'pendingCount',
        'deliveredCount',
        'cancelledCount'
    ));
}





}
