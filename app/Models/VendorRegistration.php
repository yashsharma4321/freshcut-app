<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use App\Models\VendorBank;
use App\Models\Order;
class VendorRegistration extends Model
{
use HasApiTokens, HasFactory;

protected $table = 'vendor_registration';

protected $fillable = [
    'first_name', 'last_name', 'phone_number', 'password',
    'shop_name', 'owner_name', 'shop_address', 'pin_code',
    'fssai_license_number', 'pan_number',
    'shop_photo', 'food_license_photo','verification_status','availability' , 'otp','verify_status','vendor_code',
];

protected $hidden = [
    'password',
];


public function orders()
{
return $this->hasMany(Order::class, 'vendor_id', 'id');
}

public function items(){
    return $this->hasMany(OrderItem::class,'order_id','id');
}
public function vendorBankDetail()
{
    return $this->hasOne(VendorBank::class, 'vendor_id', 'id');
}

public function address()
{
    return $this->hasOne(VendorAddress::class, 'vendor_id');
}

 public function vendorAddress()
{
    return $this->hasOne(VendorAddress::class, 'vendor_id', 'id');
}

public function vendorInventories(){
    return $this->hasMany(VendorInventory::class,'vendor_id','id');
}
public function product()
{
    return $this->belongsTo(Product::class, 'product_id');
}

}



