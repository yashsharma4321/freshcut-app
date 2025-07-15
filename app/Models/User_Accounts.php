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
    'verify_status',
    // 👈 Add this to allow mass assignment
];

      protected $hidden = [
        'password',
    ];
       

public function allusers()
{
    return $this->hastomany(Role::class, 'id');
}


public function myorder()
{
    return $this->hasMany(Order::class, 'user_id', 'id'); // Adjust foreign keys if needed
}
public function address()
{
    return $this->hasOne(User_address::class, 'user_id', 'id');
}



}
