<?php

namespace App\Http\Controllers\Cart\API;

use App\Models\CartItem;
use App\Models\Products;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class CartApiController extends Controller
{
    // Add to cart API
public function addToCart(Request $request, $product_id)
{
    $user = auth()->user();
    if(!$user){
        return "not found";
    }

    $data = array_merge($request->all(), ['product_id' => $product_id]);

    $validator = Validator::make($data, [
        'product_id' => 'required|exists:products,id',
        'quantity' => 'nullable|integer|min:1',
    ]);
    
    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $userId = $user->id;
    $quantity = $request->quantity ?? 1;

    // 🔥 Get product price
    $product = Products::find($product_id);
    if (!$product || $product->selling_price <= 0) {
        return response()->json(['message' => 'Invalid product or missing price'], 400);
    }

    $unitPrice = $product->selling_price;

    // ✅ Check if product already in cart
    $cartItem = CartItem::where('user_id', $userId)
        ->where('product_id', $product_id)
        ->first();

    if ($cartItem) {
        // Update quantity and price
        $cartItem->quantity += $quantity;
        $cartItem->price = $cartItem->quantity * $unitPrice;
        $cartItem->save();

        $message = 'Cart updated successfully';
    } else {
        // Insert new cart item
        CartItem::create([
            'user_id'    => $userId,
            'product_id' => $product_id,
            'quantity'   => $quantity,
            'price'      => $quantity * $unitPrice,
        ]);

        $message = 'Product added to cart successfully';
    }

    return response()->json([
        'message'      => $message,
        'product_id'   => $product_id,
        'quantity'     => $cartItem ? $cartItem->quantity : $quantity,
        'unit_price'   => $unitPrice,
        'total_price'  => $cartItem ? $cartItem->price : $quantity * $unitPrice,
    ], 201);
}


public function viewCart(Request $request)
{
    $user = auth()->user();

    if (!$user) {
        return response()->json(['error' => 'User not authenticated'], 401);
    }

    $userId = $user->id;

    $cartItems = \App\Models\CartItem::with('product')->where('user_id', $userId)->get();

    // ✅ Attach asset URL to product image
    $cartItems->each(function ($item) {
        if ($item->product && $item->product->product_image) {
            $item->product->product_image_url = asset('uploads/products/' . $item->product->product_image);
        } else {
            $item->product->product_image_url = null;
        }
    });

    $totalAmount = $cartItems->sum(function ($item) {
        return $item->price * $item->quantity;
    });

    return response()->json([
        'cart_items'   => $cartItems,
        'total_amount' => $totalAmount,
    ]);
}


public function updateCart(Request $request, $product_id)
{
    $validator = Validator::make($request->all(), [
        'quantity' => 'required|integer|min:1',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors(),
        ], 422);
    }
    $user = auth()->user();

    $userId = $user->id;

    $cartItem = CartItem::where('user_id', $userId)
        ->where('product_id', $product_id)
        ->first();

    if (!$cartItem) {
        return response()->json(['message' => 'Cart item not found'], 404);
    }

    $product = Products::find($product_id);
    if (!$product) {
        return response()->json(['message' => 'Product not found'], 404);
    }

    $quantity = $request->input('quantity');

    $cartItem->quantity = $quantity;
    $cartItem->price = $quantity * $product->selling_price;
    $cartItem->save();

    return response()->json(['message' => 'Cart updated successfully']);
}

public function removeFromCart($product_id)
{
    $userId = auth()->id();

    $deleted = CartItem::where('user_id', $userId)
        ->where('product_id', $product_id)
        ->delete();

    if (!$deleted) {
        return response()->json(['message' => 'Cart item not found'], 404);
    }

    return response()->json(['message' => 'Product removed from cart']);
}


}
