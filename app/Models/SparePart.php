<?php

namespace App\Models;

use App\Models\Quotation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SparePart extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'code_no',
        'name',
        'price',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function quotations()
    {
        return $this->belongsToMany(Quotation::class, 'quotation_spare_part');
    }
}
