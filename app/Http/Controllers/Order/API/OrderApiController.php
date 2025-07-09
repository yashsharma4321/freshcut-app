<?php

namespace App\Http\Controllers\Order\API;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RiderRegistration;

use App\Models\VendorRegistration;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Products;
use Illuminate\Support\Facades\Auth;

class OrderApiController extends Controller
{
   
 public function store(Request $request)
{
    try {
        // ✅ Validate the request
        $validated = $request->validate([
            'location' => 'nullable|string|min:1',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'payment_status' => 'required|in:online,cash_on_delivery', // 👈 here

            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // ✅ Ensure the user is authenticated
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $userId = $user->id;
        $totalAmount = 0;

        // ✅ Calculate total
        foreach ($validated['items'] as $item) {
            $product = Products::find($item['product_id']);
            if (!$product) {
                return response()->json(['error' => 'Product not found'], 404);
            }
            $totalAmount += $product->selling_price * $item['quantity'];
        }

        // ✅ Find nearest available rider
       $nearestVendor = \DB::table('vendor_registration')
            ->select('id', 'latitude', 'longitude')
            ->selectRaw(
                '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
                [$validated['latitude'], $validated['longitude'], $validated['latitude']]
            )
            ->where('status', 'active')
            ->where('availability', 'available')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->having('distance', '<=', 40)
            ->orderBy('distance')
            ->first();

        // ❌ If no nearby vendor found
        if (!$nearestVendor) {
            return response()->json([
                'error' => 'No vendor available within 4 km of your location.'
            ], 404);
        }



        // ✅ Create the order with rider_id and location info
        $order = Order::create([
            'user_id'      => $userId,
            'vendor_id'     => $nearestVendor?->id,
            'total_amount' => $totalAmount,
            'status'       => 'pending',
            'location'     => $validated['location'] ?? null,
            'latitude'     => $validated['latitude'],
            'longitude'    => $validated['longitude'],
            'order_code'   => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'payment_status' => $request->input('payment_status', 'cash_on_delivery'), // default to COD


        ]);

        // ✅ Add each item to order
        foreach ($validated['items'] as $item) {
            $product = Products::find($item['product_id']);
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->selling_price,
            ]);
        }

        return response()->json([
    'message' => 'Order placed successfully!',
    'order_id' => $order->id,
    'vendor_id' => $nearestVendor?->id,
    'user_id' => $userId,
], 201);

    } catch (\Throwable $e) {
        \Log::error('Order Store Error: ' . $e->getMessage());

        return response()->json([
            'error' => 'Something went wrong while placing the order.',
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

    return view('freshcut.Order', compact(
        'orders',
        'todayOrdersCount',
        'pendingCount',
        'deliveredCount',
        'cancelledCount'
    ));
}





}
