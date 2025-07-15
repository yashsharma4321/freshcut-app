<?php

namespace App\Http\Controllers\Category\API;

use App\Models\Products;
use App\Models\Category;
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
    $categories = Category::with('products')->get();

    // Update image paths using asset() helper
    $categories->map(function ($category) {
        if ($category->image) {
            $category->image = asset('storage/' . $category->image);
        }
        return $category;
    });

    $inactiveCategories = Category::where('status', 'inactive')->count();
    $totalProducts = Products::count();

    return response()->json([
        'categories' => $categories,
        'inactive_categories' => $inactiveCategories,
        'total_products' => $totalProducts,
    ]);
}


public function getCategoryProducts($id)
{
    // Get all categories
    $categories = Category::with('products')->find($id); 

    // Count of inactive categories
    $inactiveCategories = Category::where('status', 'inactive')->count();

    // Total products count
    $totalProducts = Products::count(); // no need for full namespace

    return response()->json([
        'categories' => $categories,
        'inactive_categories' => $inactiveCategories,
        'total_products' => $totalProducts,
    ]);
}











}
