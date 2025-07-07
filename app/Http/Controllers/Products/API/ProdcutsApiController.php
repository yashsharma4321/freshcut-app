<?php

namespace App\Http\Controllers\Products\API;

use App\Models\Products;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
 use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;



class ProdcutsApiController extends Controller
{
    //

public function index()
{
    $products = Products::with('category')->paginate(5);

    $totalProducts = Products::count();
    $activeproducts = Products::where('status', 'active')->count();
    $inactiveproducts = Products::where('status', 'inactive')->count();

    // ✅ One variable for stock status counts
    $stockProducts = [
        'in_stock' => Products::where('quantity', '>', 0)->count(),
        'out_of_stock' => Products::where('quantity', '<=', 0)->count(),
    ];

    $categories = Category::where('status', 'active')->paginate(5);
    $totalcategories = $categories->total();

    return view('freshcut.addProduct', compact(
        'products',
        'categories',
        'totalProducts',
        'totalcategories',
        'activeproducts',
        'inactiveproducts',
        'stockProducts' // 👈 single variable passed
    ));
}





    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

   
public function store(Request $request)
{
    try {
        $randomCode = 'PD' . rand(100, 999); // or use Str::random(6)

        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'product_name' => 'required|string',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'quantity' => 'required|numeric',
            'unit' => 'required|string',
            'piece' => 'nullable|string',
            'mrp' => 'required|numeric',
            'selling_price' => 'required|numeric',
            'saveoffer' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $category = Category::find($request->category_id);
        if (!$category) {
            return redirect()->back()->with('error', 'Category not found')->withInput();
        }

        $imageName = null;
        if ($request->hasFile('product_image')) {
            $imageName = time() . '.' . $request->file('product_image')->extension();
            $request->file('product_image')->move(public_path('uploads/products'), $imageName);
        }

        Products::create([
            'category_id'    => $request->category_id,
            'category_name'  => $category->name,
            'product_image'  => $imageName,
            'product_name'   => $request->product_name,
            'quantity'       => $request->quantity,
            'unit'           => $request->unit,
            'piece'          => $request->piece,
            'mrp'            => $request->mrp,
            'selling_price'  => $request->selling_price,
            'save_offer'     => $request->saveoffer,
            'status'         => 'active', // default status
            'product_code'   => $randomCode,
        ]);

        return redirect()->back()->with('success', 'Product created successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to create product: ' . $e->getMessage());
    }
}




//for update 
public function update(Request $request, $id)
{
    $product = Products::findOrFail($id);

    $request->validate([
        'product_name' => 'required|string',
        'product_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // ✅ Handle image upload
    if ($request->hasFile('product_image')) {
        // Delete old image
        $oldImagePath = public_path('uploads/products/' . $request->old_image);
        if (File::exists($oldImagePath)) {
            File::delete($oldImagePath);
        }

        // Save new image
        $imageName = time() . '.' . $request->file('product_image')->extension();
        $request->file('product_image')->move(public_path('uploads/products'), $imageName);
        $product->product_image = $imageName;
    }

    $product->product_name = $request->product_name;
    $product->save();

    return redirect()->back()->with('success', 'Product updated successfully');
}


public function destroy($id)
{
    $product = Products::findOrFail($id);

    // ✅ Delete product image
    $imagePath = public_path('uploads/products/' . $product->product_image);
    if (File::exists($imagePath)) {
        File::delete($imagePath);
    }

    $product->delete();

    return redirect()->back()->with('success', 'Product deleted successfully.');
}

}
