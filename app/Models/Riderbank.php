<?php

namespace App\Models;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Riderbank extends Model
{
    use HasFactory,HasApiTokens;
    protected $table = 'rider_bank_details';

    protected $fillable = [
        'bank_name',
        'rider_id',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'upi_id',
    ];

    public function Rider()
    {
        return $this->belongsTo(RiderRegistration::class, 'rider_id', 'id');
    }
}
