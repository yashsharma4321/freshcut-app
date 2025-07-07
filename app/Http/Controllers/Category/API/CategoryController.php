<?php

namespace App\Http\Controllers\Category\API;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    //

     public function index()
{
    $categories = Category::paginate(5);  // corrected model and variable name

    return view('freshcut.category', compact('categories'));  // match the variable name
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



}
