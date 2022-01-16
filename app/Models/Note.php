<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Queue\Jobs\Job;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'note',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }
}
