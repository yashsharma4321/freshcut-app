<?php

namespace App\Http\Controllers\Category\API;

use App\Models\Products;
use App\Models\Category;
use App\Models\VendorInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    //

    public function index()
{
    // Paginated categories for the view
    $categories = Category::paginate(5); 

    // Categories that have at least 1 product
    $categorycount = Category::withCount('products')
        ->having('products_count', '>', 0)
        ->count();

    // Total number of categories
    $totalCategories = Category::count();

    // Total number of products
    $totalProducts = \App\Models\Products::count();

    // Inactive categories
    $inactiveCategories = Category::where('status', 'inactive')->count();

    return view('freshcut.category', compact(
        'categories',
        'categorycount',
        'totalCategories',
        'totalProducts',
        'inactiveCategories'
    ));
}

//store category
   public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name'        => 'required|string|max:100',
        'description' => 'nullable|string|max:300',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'status'      => 'nullable|in:active,inactive',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $data = $validator->validated();

    // Handle image upload if exists
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('category_images', 'public');
        $data['image'] = $imagePath;
    }

    // Default status if not provided
    if (!isset($data['status'])) {
        $data['status'] = 'active';
    }

    $category = Category::create($data);

   return redirect()->back()->with('success', 'Category Created Successfully.');

}
public function getcategory()
{
    $vendor = auth()->user();

    if (!$vendor) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    // Load all categories with their products
    $categories = Category::with('products')->get();

    $categories->map(function ($category) use ($vendor) {
        // ✅ Category image as full URL
        if ($category->image) {
            $category->image = asset('storage/' . $category->image);
        }

        // ✅ Loop through products
        $category->products->map(function ($product) use ($vendor) {
            // ✅ Stock quantity for this vendor
            $inventory = VendorInventory::where('product_id', $product->id)
                ->where('vendor_id', $vendor->id)
                ->first();

            $product->stock_quantity = $inventory ? $inventory->stock_quantity : 0;

            // ✅ Product image as full URL
            if ($product->product_image) {
                $product->product_image = asset('uploads/products/' . $product->product_image);
            } else {
                $product->product_image = asset('uploads/products/default.png');
            }

            return $product;
        });

        return $category;
    });

    return response()->json([
        'categories' => $categories,
    ]);
}

public function getcategoryusers()
{
    $categories = \App\Models\Category::all();

    foreach ($categories as $category) {
        if ($category->image) {
            $category->image = asset('storage/category_images/' . basename($category->image));
        } else {
            $category->image = null;
        }
    }

    return response()->json([
        'categories' => $categories,
    ]);
}




public function getCategoryProducts($id)
{
    // Get category with products
    $category = Category::with('products')->find($id); 

    if (!$category) {
        return response()->json(['error' => 'Category not found'], 404);
    }

    // Modify product image path for each product
    foreach ($category->products as $product) {
        $product->product_image = $product->product_image
            ? asset('uploads/products/' . $product->product_image)
            : null;
    }

    // Count of inactive categories
    $inactiveCategories = Category::where('status', 'inactive')->count();

    // Total products count
    $totalProducts = Products::count();

    return response()->json([
        'categories' => $category,
        'inactive_categories' => $inactiveCategories,
        'total_products' => $totalProducts,
    ]);
}










}
