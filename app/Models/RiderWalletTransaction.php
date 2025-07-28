<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiderWalletTransaction extends Model
{
    use HasFactory;

     protected $fillable = [
        'rider_id',
        'amount',
        'action_type',
        'payment_mode',
        'status',
        'description',
        'transacted_at',
    ];

    protected $dates = ['transacted_at'];

    public function rider()
    {
        return $this->belongsTo(RiderRegistration::class, 'rider_id');
    }
    // public function transaction(){
    //     return $this->hasMany(RiderWallet::class,'rider_id','id');
    // }
    
}
