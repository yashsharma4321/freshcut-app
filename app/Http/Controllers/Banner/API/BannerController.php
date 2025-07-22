<?php

namespace App\Http\Controllers\Banner\API;

use App\Models\Banner;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
//     public function store(Request $request)
// {
//     try {
//         $validator = Validator::make($request->all(), [
//             'offer_title' => 'required|string|max:100',
//             'sub_text'    => 'nullable|string|max:255',
//             'tag'         => 'required|string|max:100',
//             // 'image'       => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
//             'start_date'  => 'required|date',
//             'end_date'    => 'required|date|after_or_equal:start_date',
           
//         ]);

//         if ($validator->fails()) {
//             return response()->json(['errors' => $validator->errors()], 422);
//         }

//         $data = $validator->validated();

//         // if ($request->hasFile('image')) {
//         //     $imagePath = $request->file('image')->store('banner_image', 'public');
//         //     $data['image'] = $imagePath;
//         // }


//         $banner = Banner::create($data);

//         return response()->json([
//             'message' => 'Banner created successfully.',
//             'data' => $banner
//         ], 201);

//     } catch (\Exception $e) {
//         return response()->json([
//             'error' => 'Something went wrong.',
//             'details' => $e->getMessage()
//         ], 500);
//     }
// }

public function toggleStatus($id)
{
    $banner = Banner::findOrFail($id);
    $banner->status = $banner->status === 'active' ? 'inactive' : 'active';
    $banner->save();

    return redirect()->back()->with('success', 'Banner status updated.');
}

public function destroy($id)
{
    $banner = Banner::findOrFail($id);

    // Delete image file if it exists
    if ($banner->image && file_exists(public_path('assets/images/' . $banner->image))) {
        unlink(public_path('assets/images/' . $banner->image));
    }

    $banner->delete();

    return redirect()->back()->with('success', 'Banner deleted successfully.');
}

 public function index()
{
    $banner = Banner::get();  // corrected model and variable name

    return view('freshcut.banner', compact('banner'));  // match the variable name
}
public function store(Request $request)
{
    $validated = $request->validate([
        'offer_title' => 'required|string|max:255',
        'sub_text'    => 'nullable|string',
        'tag'         => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'link'        => 'nullable|url|max:500',
        'start_date'  => 'required|date',
        'end_date'    => 'required|date|after_or_equal:start_date',
        'status'      => 'in:active,inactive',
    ]);

    if ($request->hasFile('image')) {
        // Store image in storage/app/public/banner and get path
        $path = $request->file('image')->store('banner', 'public');
        $validated['image'] = $path; // Save 'banner/filename.jpg' to DB
    }

    Banner::create($validated);

    return redirect()->back()->with('success', 'Banner created successfully!');
}
public function getbanners(Request $request)
{
    $banners = \App\Models\Banner::all();

    // Add full URL path to image stored in storage/app/public/banner
    $banners->transform(function ($banner) {
        if ($banner->image) {
            $banner->image_url = asset('storage/' . $banner->image);
        } else {
            $banner->image_url = null;
        }
        return $banner;
    });

    return response()->json([
        'success' => true,
        'banners' => $banners,
    ]);
}



}
