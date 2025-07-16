<?php

namespace App\Http\Controllers\Inventory\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorInventory;
use App\Models\Products;
use Illuminate\Support\Facades\Validator;

class VendorInventoryController extends Controller
{
    // ✅ Add or update stock for a product
  public function store(Request $request)
    {
        $vendor = auth()->user();

        if (!$vendor) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validator = Validator::make($request->all(), [
            'product_id'     => 'required|exists:products,id',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $product = Products::find($request->product_id);

        // Update if exists, else create
        $inventory = VendorInventory::updateOrCreate(
            [
                'vendor_id' => $vendor->id,
                'product_id' => $product->id
            ],
            [
                'stock_quantity' => $request->stock_quantity,
                'category_id' => $product->category_id // optional if you included it in the table
            ]
        );

        return response()->json([
            'message' => 'Stock updated successfully',
            'inventory' => $inventory
        ]);
    }


    // ✅ View stock for all products of this vendor
    public function index()
    {
        $vendor = auth()->user();

        if (!$vendor) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $inventory = VendorInventory::with('product')
            ->where('vendor_id', $vendor->id)
            ->get();
        
if ($inventory->isEmpty()) {
    return response()->json([
        'message' => 'No inventory data available.'
    ], 200); // or 204 for no content
}        
        return response()->json([
            'message' => 'Vendor inventory fetched successfully',
            'data' => $inventory
        ]);
    }

    // ✅ View stock of a specific product
    public function show($product_id)
    {
        $vendor = auth()->user();

        if (!$vendor) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $inventory = VendorInventory::where('vendor_id', $vendor->id)
            ->where('product_id', $product_id)
            ->with('product')
            ->first();

        if (!$inventory) {
            return response()->json(['error' => 'No stock found for this product'], 404);
        }

        return response()->json(['inventory' => $inventory]);
    }


    public function showOrdersStocksCount(Request $request)
{
    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    // Get all vendor inventory entries where stock is 0 or less
    $outOfStockItems = VendorInventory::where('vendor_id', $vendor->id)
        ->where('stock_quantity', '<=', 0)
        ->pluck('product_id')
        ->toArray();

    return response()->json([
        'out of stock' => count($outOfStockItems),
        'product id' => $outOfStockItems // optional: for debugging
    ]);
}public function getInventoryData()
{
    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $rawInventory = \App\Models\VendorInventory::with(['product', 'vendor'])->get();

    $groupedInventory = $rawInventory->groupBy('product_id')->map(function ($items) {
        $first = $items->first();

        $totalQuantity = $items->sum('stock_quantity');
        $price = $first->product->selling_price;
        $totalValue = $totalQuantity * $price;

        $vendorDetails = $items->pluck('vendor')->unique('id')->map(function ($vendor) {
            return [
                'id'           => $vendor->id,
                'shop_name'    => $vendor->shop_name,
                'owner_name'   => $vendor->owner_name,
                'phone'        => $vendor->phone_number,
                'status'       => $vendor->status,
                'availability' => $vendor->availability,
            ];
        })->values();

        return (object) [
            'product_id'     => $first->product_id,
            'vendors'        => $vendorDetails,
            'stock_quantity' => $totalQuantity,
            'unit'           => $first->product->unit,
            'price'          => $price,
            'total_value'    => $totalValue,
            'product_name'   => $first->product->product_name,
            'product_code'   => $first->product->product_code,
            'category_name'  => $first->product->category_name,
            'product_image'  => $first->product->product_image,
            'status'         => $totalQuantity > 0 ? 'Available' : 'Unavailable',
            'created_at'     => $first->created_at->format('d M Y'),
            'time'           => $first->created_at->format('h:i A'),
        ];
    })->values();

    return view('freshcut.inventory', compact('groupedInventory'));
}




    
}
