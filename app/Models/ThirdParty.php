<?php

namespace App\Models;

use App\Models\Quotation;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ThirdParty extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'amount',
        'vendor_id',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function quotations()
    {
        return $this->belongsToMany(Quotation::class, 'quotation_third_party');
    }
}
