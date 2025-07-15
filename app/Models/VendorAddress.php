<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorAddress extends Model
{
    use HasFactory;
    protected $fillable = [
        'vendor_id',
        'address_line',
        'pin_code',
        'latitude',
        'longitude',
    ];

    public function vendor()
    {
        return $this->belongsTo(VendorRegistration::class, 'vendor_id');
    }
}
