<?php

namespace App\Models;

use App\Models\CarReceive;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CarPart extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_part_name',
    ];

    public function carInventory()
    {
        return $this->belongsTo(CarInventory::class);
    }
}
