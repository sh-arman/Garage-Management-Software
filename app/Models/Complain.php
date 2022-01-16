<?php

namespace App\Models;

use App\Models\ComplainSubCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Complain extends Model
{
    use HasFactory;

    protected $fillable = [
        'complain_sub_category_id',
        'job_id',
        'remarks',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function complainSubCategory()
    {
        return $this->belongsTo(ComplainSubCategory::class);
    }



}
