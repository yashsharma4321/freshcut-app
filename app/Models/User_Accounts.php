<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;


class User_Accounts extends Model
{
    use HasFactory,HasApiTokens;
     protected $table = 'user_accounts';
     
protected $fillable = [
    'first_name',
    'last_name',
    'phone_number',
    'password',
    'referral_code',
    'status',
    'user_code',
    'latitude',
    'longitude',
    'location',
    'otp',
    'otp_expires_at' // 👈 Add this to allow mass assignment
];

      protected $hidden = [
        'password',
    ];
       

public function allusers()
{
    return $this->hastomany(Role::class, 'id');
}

public function address()
{
    return $this->hasOne(UserAddress::class, 'user_id');
}

}
