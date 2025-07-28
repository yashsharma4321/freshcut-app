<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ this replaces Model

{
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

public function transaction(){
    return $this->hasMany(Transaction::class,'user_id','id');
}
public function myorder()
{
    return $this->hasMany(Order::class, 'user_id', 'id'); // Adjust foreign keys if needed
}
public function orderitem(){
    return $this->hasMany(orderitem::class,'order_id','id');
}
public function mycart(){
    return $this->hasMany(CartItem::class,'user_id','id');
}
public function address()
{
    return $this->hasMany(User_address::class, 'user_id', 'id');
}

public function addressuser(){

    return $this->hasMany(User_address::class,'user_id','id');
    
}
public function transactions()
{
    return $this->hasMany(\App\Models\Transaction::class);
}

}
}