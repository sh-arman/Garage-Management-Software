<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplainSubCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'complain_category_id'
    ];

    public function complainCategory()
    {
        return $this->belongsTo(ComplainCategory::class);
        // return $this->belongsTo('App\Models\ComplainCategory', 'complain_category_id');
    }
}
