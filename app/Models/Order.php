<?php

namespace App\Models;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\VendorRegistration;
use App\Models\VendorAddress;

use App\Models\RiderRegistration;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vendor_id',
        'total_amount',
        'status',
        'location',
        'latitude',
        'longitude',
        'order_code',
        'payment_status',
        'delivery_charge',
        'vendor_amount',
        'admin_amount'
    ];

    public function user()
    {
        return $this->belongsTo(User_Accounts::class, 'user_id');
    }

    public function products(){
        return $this->hasOne(Products::class,'id');
    }
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function vendor()
    {
        return $this->belongsTo(VendorRegistration::class, 'vendor_id');
    }

    public function vendorAddress()
{
    return $this->hasOne(VendorAddress::class, 'vendor_id', 'id');
}

    public function rider()
    {
        return $this->belongsTo(RiderRegistration::class, 'rider_id');
    }

    public function order_items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }

    // ✅ Override created_at directly
    public function getCreatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('d/m/Y');
    }

    // ✅ Override updated_at directly
    public function getUpdatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('d/m/Y');
    }
}
