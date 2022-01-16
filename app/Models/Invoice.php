<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'service_charge_id',
        // 'service_category_id',
        'amount',
        'note_id',
        'remarks',
        'invoice_discount'

        // 'outtime',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}
