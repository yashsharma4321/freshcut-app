<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use App\Models\User; // ✅ Capital "M" in Models

class Role extends Model
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'name',
        'description',
        'status',
        'permissions',
    ];

    // ✅ Correct casting so "permissions" becomes array
protected $casts = ['permissions' => 'array'];

    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }

    
}
