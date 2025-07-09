<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order_status_log extends Model
{
    use HasFactory;

     protected $table = 'order_status_logs';

    public $timestamps = false; // because you're using `changed_at` manually

    protected $fillable = [
        'order_id',
        'status',
        'changed_by',
        'changed_at'
    ];
}
