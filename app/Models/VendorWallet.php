<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorWallet extends Model
{
    use HasFactory;

     protected $table = 'vendor_wallets';

    protected $fillable = [
        'vendor_id',
        'balance',
        'total_earned',
        // 'total_withdrawn',
    ];

    public function vendor()
    {
        return $this->belongsTo(VendorRegistration::class, 'vendor_id');
    }
}
