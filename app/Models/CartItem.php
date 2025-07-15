<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',     // or 'vendor_id' if applicable
        'product_id',
        'quantity',
        'price',
    ];

    // Relationship with Product
    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    // Relationship with User (or Vendor)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // or VendorRegistration if vendors
    }
}
