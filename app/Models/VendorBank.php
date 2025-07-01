<?php
namespace App\Models;
use App\Models\VendorRegistration;

use Illuminate\Database\Eloquent\Model;

class VendorBank extends Model
{
    // 👇 this tells Laravel to use your actual table name
    protected $table = 'vendor_bank_details';

    protected $fillable = [
        'vendor_id',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'upi_id',
    ];

    public function vendor()
    {
        return $this->belongsTo(VendorRegistration::class, 'vendor_id', 'id');
    }

}
