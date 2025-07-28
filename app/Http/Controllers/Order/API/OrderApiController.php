<?php

namespace App\Http\Controllers\Order\API;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RiderRegistration;
use App\Models\Transaction;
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
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // ✅ Validate input
        $validator = Validator::make($request->all(), [
            'payment_status' => 'required|in:online,cash_on_delivery',
            'payment_method' => 'required|string|max:50', // e.g., upi, card, etc.
            'transaction_id' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed', 'messages' => $validator->errors()], 422);
        }

        $paymentStatus = $request->payment_status;
        $paymentMethod = $request->payment_method;
        $transactionId = $request->transaction_id;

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
        $deliveryCharge = max(20, min(ceil($distance) * 5, 200));

        // ✅ Inventory check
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

        // ✅ Calculate amounts
        $totalAmount = 0;
        $adminAmount = 0;
        foreach ($cartItems as $item) {
            $subtotal = $item->quantity * $item->product->selling_price;
            $totalAmount += $subtotal;
            $adminAmount += $subtotal * 0.10;
        }
        $totalAmount += $deliveryCharge;
        $vendorAmount = $totalAmount - $adminAmount;

        // ✅ Payment check
        if ($paymentStatus === 'online' && !$transactionId) {
            return response()->json(['error' => 'Online payment must have transaction ID'], 422);
        }

        DB::beginTransaction();

        // ✅ Wallet update
        $vendorId = $nearestVendor->vendor_id;
        $newVendorBalance = ($vendorAmount + (\App\Models\VendorWallet::where('vendor_id', $vendorId)->value('balance') ?? 0));

        \App\Models\VendorWallet::updateOrCreate(
            ['vendor_id' => $vendorId],
            ['balance' => $newVendorBalance, 'total_earned' => $newVendorBalance]
        );

        // ✅ Order creation
        $order = \App\Models\Order::create([
            'user_id'         => $user->id,
            'vendor_id'       => $vendorId,
            'total_amount'    => $totalAmount,
            'delivery_charge' => $deliveryCharge,
            'admin_amount'    => $adminAmount,
            'vendor_amount'   => $vendorAmount,
            'status'          => 'pending',
            'location'        => $address->address_line,
            'latitude'        => $address->latitude,
            'longitude'       => $address->longitude,
            'order_code'      => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'payment_status'  => $paymentStatus,
        ]);

        // ✅ Order items
        foreach ($cartItems as $item) {
            \App\Models\OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->selling_price,
            ]);

            $inventory = \App\Models\VendorInventory::where('vendor_id', $vendorId)
                ->where('product_id', $item->product_id)
                ->first();

            if ($inventory) {
                $inventory->stock_quantity = max(0, $inventory->stock_quantity - $item->quantity);
                $inventory->save();
            }
        }

        // ✅ Transaction record
        \App\Models\Transaction::create([
            'order_id'        => $order->id,
            'user_id'         => $user->id,
            'payment_method'  => $paymentMethod,
            'payment_status'  => $paymentStatus,
            'transaction_id'  => $transactionId,
            'amount'          => $totalAmount,
            'status'          => $paymentStatus === 'cash_on_delivery' ? 'pending' : 'success',
        ]);

        // ✅ Clear cart
        \App\Models\CartItem::where('user_id', $user->id)->delete();

        DB::commit();

        return response()->json([
            'message'         => 'Order placed successfully!',
            'order_id'        => $order->id,
            'vendor_id'       => $vendorId,
            'user_id'         => $user->id,
            'distance_km'     => round($distance, 2),
            'delivery_charge' => $deliveryCharge,
            'admin_amount'    => $adminAmount,
            'vendor_amount'   => $vendorAmount,
            'total_amount'    => $totalAmount,
        ], 201);

    } catch (\Throwable $e) {
        DB::rollBack();
        \Log::error('Order Store Error: ' . $e->getMessage());
        return response()->json([
            'error' => 'Something went wrong.',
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
