<?php

namespace App\Models;

use App\Models\Quotation;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceCharge extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'service_category_id',
        'code',
        'amount'
    ];

    public function quotations()
    {
        return $this->belongsToMany(Quotation::class, 'quotation_service_charge');
    }

    public function serviceCategory()
    {
        return $this->belongsTo(ServiceCategory::class);
    }
}
