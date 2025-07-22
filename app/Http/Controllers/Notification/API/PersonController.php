<?php

namespace App\Http\Controllers\Notification\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User_Accounts;
use App\Models\VendorRegistration;
use App\Models\RiderRegistration;


class PersonController extends Controller
{
    public function getAllPersons()
    {
        $data = [
            'partner' => VendorRegistration::select('id', 'shop_name as name')->get(),
            'user'    => User_Accounts::select('id', 'first_name as name')->get(),
            'rider'   => RiderRegistration::select('id', 'first_name as name')->get(),
        ];

        return response()->json($data);
    }
}
