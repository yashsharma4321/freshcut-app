<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;


class RiderRegistration extends Model
{
    use HasFactory,HasApiTokens;

    protected $table = 'rider_registration';

    protected $fillable = [
        'first_name',
        'last_name',
        'phone_number',
        'email',
        'password',
        
        'date_of_birth',
        'address',
        'pincode',
        'pan_number',
        'driving_licence_number',
        'driving_licence_photo',
        'profile_photo',
        'orders_delivered',
        'status',
        'availability',
        'latitude', 'longitude','rider_code',
    ];

    protected $hidden = [
        'password',
    ];

    
     public function riderBankDetail()
    {
        return $this->hasOne(Riderbank::class, 'rider_id', 'id');
    }
public function walletTransactions()
{
    return $this->hasMany(RiderWalletTransaction::class, 'rider_id');
}
}
