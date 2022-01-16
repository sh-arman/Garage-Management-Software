<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_type',
        'company_name',
        'company_phone',
        'company_email',
        'company_website',
        'company_address',
        'company_postal_code',
        'supplier_name',
        'supplier_phone',
        'supplier_email',
        'supplier_nid',
        'supplier_trade_licence',
        'supplier_etin'
    ];
}
