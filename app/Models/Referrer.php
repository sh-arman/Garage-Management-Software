<?php

namespace App\Models;

use App\Models\Job;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Referrer extends Model
{
    use HasFactory;


    protected $fillable = [
        'name',
        'email',
        'phone',
        'nid',
        'bank_name',
        'bank_branch',
        'ac_no'
    ];



    public function jobs()
    {
        return $this->hasMany(Job::class,'referrer_id','id');
        //return $this->belongsTo(Job::class, 'job_id');
    }
}
