<?php

namespace App\Models;

use App\Models\Job;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'gender',
        'address',
        'company_contact',
        'is_company',
        'company_name',
        'company_owner',
        'contact_number',
        'compnay_address',
        'contact_person_name',
        'contact_person_phone',
        // 'company_contact'
    ];

    public function vehicle()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function job()
    {
        return $this->hasMany(Job::class);
    }
}
