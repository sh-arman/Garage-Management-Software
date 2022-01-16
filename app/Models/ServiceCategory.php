<?php

namespace App\Models;

use App\Models\ServiceCharge;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function serviceCharges()
    {
        return $this->hasMany(ServiceCharge::class, 'service_category_id');
    }
}
