<?php

namespace App\Http\Controllers\Order\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderItem;
use App\Models\Products;
use App\Models\Order;

class OrderItemApiController extends Controller
{
    // ✅ List all order items
    public function index()
    {
        $items = OrderItem::with(['product', 'order'])->get();

        return response()->json($items);
    }

    // ✅ Show a specific order item
    public function show($id)
    {
        $item = OrderItem::with(['product', 'order'])->find($id);

        if (!$item) {
            return response()->json(['error' => 'Order item not found'], 404);
        }

        return response()->json($item);
    }

    // ✅ Create a new order item (optional, for admin/manual use)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0'
        ]);

        $orderItem = OrderItem::create($validated);

        return response()->json([
            'message' => 'Order item created successfully',
            'data' => $orderItem
        ]);
    }
}
