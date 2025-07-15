<?php

namespace App\Models;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory, HasApiTokens;

    protected $table = 'banners';

   protected $fillable = [
    'offer_title',
    'sub_text',
    'tag',
    'image',
    'start_date',
    'end_date',
    'status',
    'link',
];


    // Optional: Accessor to auto-calculate status
   
}
