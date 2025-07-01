<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use App\Models\VendorBank;

class VendorRegistration extends Model
{
    use HasApiTokens, HasFactory;

    protected $table = 'vendor_registration';

    protected $fillable = [
        'first_name', 'last_name', 'phone_number', 'password',
        'shop_name', 'owner_name', 'shop_address', 'pin_code',
        'fssai_license_number', 'food_license_number', 'pan_number',
        'shop_photo', 'food_license_photo',
    ];

    protected $hidden = [
        'password',
    ];

    // Automatically hash password when set
    // public function setPasswordAttribute($value)
    // {
    //     $this->attributes['password'] = Hash::make($value);
    // }
 public function vendorBankDetail()
    {
        return $this->hasOne(VendorBank::class, 'vendor_id', 'id');
    }
}



