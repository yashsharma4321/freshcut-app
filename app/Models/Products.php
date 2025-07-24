<?php

namespace App\Models;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

     protected $table = 'products';

    // Mass assignable fields
   protected $fillable = [
    'category_id',
    'category_name',
    'product_image',
    'product_name',
    'product_description',
    'quantity',
    'unit',
    'mrp',
    'selling_price',
    'save_offer',
    'piece', // if you plan to save this too
    'status',
    'product_code',


];

   public function category()
{
    return $this->belongsTo(Category::class, 'category_id');
}


}
