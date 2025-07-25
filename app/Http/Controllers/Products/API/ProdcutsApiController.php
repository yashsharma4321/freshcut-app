<?php

namespace App\Http\Controllers\Products\API;

use App\Models\Products;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
 use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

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
    
$categories = Category::where('status', 'active')->get();
$totalcategories = $categories->count();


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
        $randomCode = 'PD' . strtoupper(Str::random(6));

        $validator = Validator::make($request->all(), [
            'category_id'   => 'required|exists:categories,id',
            'product_name'  => 'required|string|max:255',
            'product_description'=>'required|string|max:500',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'quantity'      => 'required|numeric',
            'unit'          => 'required|string|max:50', // make sure DB column can handle this
            'piece'         => 'nullable|string|max:50',
            'mrp'           => 'required|numeric',
            'selling_price' => 'required|numeric',
            'saveoffer'     => 'nullable|string|max:100',
            'product_code'  => 'unique:products,product_code'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $category = Category::find($request->category_id);
        if (!$category) {
            return redirect()->back()->with('error', 'Category not found')->withInput();
        }

        $imageName = null;
        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');

            if (!$file->isValid()) {
                return redirect()->back()->with('error', 'Invalid image uploaded.')->withInput();
            }

            $imageName = time() . '.' . $file->extension();
            $file->move(public_path('uploads/products'), $imageName);
        }

        DB::beginTransaction();

        Products::create([
            'category_id'    => $request->category_id,
            'category_name'  => $category->name,
            'product_image'  => $imageName,
            'product_name'   => $request->product_name,
            'product_description'=>$request->product_description,
            'quantity'       => $request->quantity,
            'unit'           => $request->unit,
            'piece'          => $request->piece,
            'mrp'            => $request->mrp,
            'selling_price'  => $request->selling_price,
            'save_offer'     => $request->saveoffer,
            'status'         => 'active',
            'product_code'   => $randomCode,
        ]);

        DB::commit();

        return redirect()->back()->with('success', 'Product created successfully!');
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Product creation failed', ['error' => $e->getMessage()]);
        return redirect()->back()->with('error', 'Failed to create product: ' . $e->getMessage())->withInput();
    }
}




//for update public function update(Request $request, $id)
public function update(Request $request, $id)

{
    try {
        $product = Products::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'product_name'  => 'required|string',
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ✅ Handle image upload
        if ($request->hasFile('product_image')) {
            // Delete old image if exists
            if ($request->old_image) {
                $oldImagePath = public_path('uploads/products/' . $request->old_image);
                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }

            // Save new image
            $imageName = time() . '.' . $request->file('product_image')->extension();
            $request->file('product_image')->move(public_path('uploads/products'), $imageName);
            $product->product_image = $imageName;
        }

        $product->product_name = $request->product_name;
        $product->save();

        return redirect()->back()->with('success', 'Product updated successfully');

    } catch (\Exception $e) {
        Log::error('Product update failed', [
            'product_id' => $id,
            'error' => $e->getMessage(),
        ]);

        return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
    }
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


public function getProduct($id)
{
 $product = Products::find($id);    

    // Agar image hai toh full path lagao
    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found',
        ], 404);
    }
    $product->product_image_url = $product->product_image
        ? asset('uploads/products/' . $product->product_image)
        : null;

    return response()->json([
        'success' => true,
        'product' => $product,
    ]);
}


public function bestproducts(Request $request)
{
    $products = Products::all();

    if ($products->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No products found',
        ], 404);
    }

    // Add full image path to each product
    $products = $products->map(function ($product) {
        $product->product_image_url = $product->product_image
            ? asset('uploads/products/' . $product->product_image)
            : null;
        return $product;
    });

    return response()->json([
        'success' => true,
        'products' => $products,
    ]);
}




}
