<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory,HasApiTokens;
    protected $table = 'categories';

    protected $fillable = [
        'image',
        'status',
        'name',
        'description'
    ];

   public function products()
{
    return $this->hasMany(Products::class, 'category_id');
}

}
