<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorInventory extends Model
{
    use HasFactory;
   

    protected $fillable = ['vendor_id', 'product_id', 'stock_quantity'];

    public function vendor()
    {
        return $this->belongsTo(VendorRegistration::class, 'vendor_id');
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }


}
