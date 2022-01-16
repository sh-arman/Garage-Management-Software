<?php

namespace App\Models;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VehicleBrand extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function vehicle()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function models()
    {
        return $this->hasMany(VehicleModel::class);
    }
}
