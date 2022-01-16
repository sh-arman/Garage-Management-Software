<?php

namespace App\Models;

use App\Models\Job;
use App\Models\Customer;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'brand_id',
        'model_id',
        'year',
        'seats',
        'colour',
        'body_style',
        'vehicle_type',
        'fuel_type',
        'cc',
        'country_origin',
        'registration_number',
        'chesis_number',
        'engine_number',
        'metro',
        'serial',
        'number_plate'
        // 'odo',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function brand()
    {
        return $this->belongsTo(VehicleBrand::class);
    }

    public function model()
    {
        return $this->belongsTo(VehicleModel::class);
    }

    public function job()
    {
        return $this->hasMany(Job::class);
    }

}
