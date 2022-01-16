<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'car_part_id',
        'qty'
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function carparts()
    {
        return $this->hasMany(CarPart::class,'id','car_part_id');
      ///return $this->hasMany(CarPart::class);
    }
}
