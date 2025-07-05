<?php

namespace App\Http\Controllers\Role\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
class RoleApiController extends Controller
{
    //
public function showall()
{
    $roles = Role::select('id', 'name', 'description', 'status', 'permissions')->get();

    return view('freshcut.role', compact('roles'));
}



      public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'permissions' => 'nullable|array',
        ]);

        Role::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'permissions' => $request->permissions ?? [],
        ]);

        return redirect()->back()->with('success', 'Role created successfully!');
    }
}
