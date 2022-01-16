<?php

namespace App\Models;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VehicleModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'vehicle_brand_id'
    ];

    public function vehicle()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function brand()
    {
        return $this->belongsTo(VehicleBrand::class, 'vehicle_brand_id' ,'id');
    }
}
