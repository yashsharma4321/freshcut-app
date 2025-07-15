<?php

namespace App\Models;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\VendorRegistration;

use App\Models\RiderRegistration;


class Order extends Model
{
    use HasFactory;

    // ✅ Fillable fields if you're using mass assignment
    protected $fillable = [
        'user_id',
        'vendor_id',
        'total_amount',
        'status',
        'location', // <-- add this
        'latitude',
        'longitude',
        'order_code',
        'payment_status'
    ];

    // ✅ Each order belongs to a user
    public function user()
    {
    return $this->belongsTo(User_Accounts::class, 'user_id');
    }

    // ✅ Each order has many items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function vendor()
{
    return $this->belongsTo(VendorRegistration::class, 'vendor_id');
}

public function rider()
{
    return $this->belongsTo(RiderRegistration::class, 'rider_id');


}

public function order_items()
{
    return $this->hasMany(OrderItem::class, 'order_id', 'id');
}


// public function user()
// {
//     return $this->belongsTo(\App\Models\UserAccount::class, 'user_id');
// }

}
