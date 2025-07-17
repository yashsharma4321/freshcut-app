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
}

public function getInventoryData()
{
    $vendor = auth()->user();

    if (!$vendor) {
        return redirect()->route('login')->with('error', 'Unauthorized access.');
    }

    $rawInventory = VendorInventory::with(['product.category', 'vendor'])->get();

    $groupedInventory = $rawInventory->groupBy('product_id')->map(function ($items, $productId) {
    $firstItem = $items->first();
    $product = $firstItem->product;

    // ✅ Now build the vendors array from $items
    $vendors = $items->map(function ($item) {
        return [
            'vendor_id'      => $item->vendor->id,
            'owner_name'     => $item->vendor->owner_name ?? 'N/A',
            'shop_name'      => $item->vendor->shop_name ?? 'N/A',
            'status'         => $item->vendor->status ?? 'inactive',
            'stock_quantity' => $item->stock_quantity ?? 0,
        ];
    });

    return (object)[
        'product_id'      => $productId,
        'product_name'    => $product->product_name ?? 'N/A',
        'product_code'    => $product->product_code ?? 'N/A',
        'product_image'   => $product->product_image ?? 'default.png',
        'category_name'   => $product->category->name ?? 'N/A',
        'unit'            => $product->unit ?? 'pcs',
        'selling_price'   => $product->selling_price ?? 0,
        'stock_quantity'  => $items->sum('stock_quantity'),
        'total_value'     => $items->sum(function ($item) use ($product) {
            return $item->stock_quantity * ($product->selling_price ?? 0);
        }),
        'vendor_ids'      => $items->pluck('vendor_id')->unique()->values()->all(),
        'vendors'         => $vendors, // ✅ add this
        'created_at'      => $firstItem->created_at,
        'time'            => $firstItem->created_at->diffForHumans(),
    ];
})->values();

    return view('freshcut.inventory', compact('groupedInventory','rawInventory'));
}

    
}
