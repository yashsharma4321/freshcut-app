<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiderAddress extends Model
{
    use HasFactory;

      protected $fillable = [
        'rider_id', 'location', 'latitude', 'longitude',
    ];

    public function rider()
    {
        return $this->belongsTo(RiderRegistration::class, 'rider_id');
    }
}
