<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiderWallet extends Model
{
    use HasFactory;
     protected $fillable = [
        'rider_id',
        'balance',
        'last_credited_at',
        'last_debited_at',
    ];

    public function rider()
    {
        return $this->belongsTo(RiderRegistration::class, 'rider_id');
    }
   public function transaction()
{
    return $this->hasOne(RiderWalletTransaction::class, 'rider_id', 'rider_id')->latest('created_at');
}
    
}
