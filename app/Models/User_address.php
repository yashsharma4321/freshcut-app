<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User_address extends Model
{
    use HasFactory;

    protected $table = 'user_addresses'; // optional, if you're using snake_case plural

    protected $fillable = [
        'user_id',
        'house_no',
        'floor',
        'landmark',
        'label',
        'receiver_phone_number',
        'address_line',
        'city',
        'state',
        'postal_code',
        'country',
        'latitude',
        'longitude',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(UserAccount::class, 'user_id');
    }
}
