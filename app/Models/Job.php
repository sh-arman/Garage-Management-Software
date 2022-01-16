<?php

namespace App\Models;

use App\Models\Vehicle;
use App\Models\Complain;
use App\Models\Customer;
use App\Models\GatePass;
use App\Models\Quotation;
use App\Models\CarReceive;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_card_no',
        'customer_id',
        'vehicle_id',
        'job_nature_id',
        'description',
        'customer_signature',
        'technical_signature',
        'service_advisor_signature',
        'approved_signature',
        'intime',
        'note_id',
        'referrer_id',
        'odo',
        // 'outtime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class,'customer_id','id');
    }

    // public function referrer_customer() {
    //     return $this->belongsTo(Customer::class,'referrer_id','id');
    // }

    public function referrer()
    {
      return $this->belongsTo(Referrer::class,'referrer_id','id');
    }


    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class,'vehicle_id','id');
    }

    public function quotations()
    {
        return $this->hasMany(Quotation::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function complains()
    {
        return $this->hasMany(Complain::class);
    }

    public function gatePasses()
    {
        return $this->hasMany(GatePass::class);
    }

    public function carInventories()
    {
        return $this->hasMany(CarInventory::class, 'job_id','id');
       // return $this->hasMany(CarInventory::class);
    }

    public function jobNatures()
    {
        return $this->hasMany(JobNature::class);
    }


    public function notes()
    {
        return $this->hasMany(Note::class);
    }


    // protected $casts = [
    //     'note_id' => 'array',
    // ];
}
