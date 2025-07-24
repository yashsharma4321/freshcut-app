<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorEarning extends Model
{
    use HasFactory;

    protected $table = 'vendor_earnings';

    protected $fillable = [
        'vendor_id',
        'amount',
        'type',         // credit / debit
        'description',  // reason (e.g., order commission, refund)
        'status',       // pending / completed / failed
    ];

    public function vendor()
    {
        return $this->belongsTo(VendorRegistration::class, 'vendor_id');
    }
}
