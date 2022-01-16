<?php

namespace App\Models;

use App\Models\Note;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'note_id',
        'quotation_discount',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function spareParts()
    {
        return $this->belongsToMany(SparePart::class,'quotation_spare_part')
        ->withPivot('spare_part_quantity','spare_part_unitprice','spare_part_amount','spare_part_remarks');
    }

    public function thirdParties()
    {
        return $this->belongsToMany(ThirdParty::class, 'quotation_third_party')
        ->withPivot('third_party_quantity','third_party_unitprice','third_party_amount','third_party_remarks');
    }

    public function serviceCharges()
    {
        return $this->belongsToMany(ServiceCharge::class, 'quotation_service_charge')
        ->withPivot('service_category_id','service_charge_id','service_charge_amount','service_charge_remarks');
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function parsedNotes()
    {
        $notes = [];

        foreach(json_decode($this->note_id) as $note) {
            $noteInstance = Note::find($note->note_id);
            array_push($notes, $noteInstance);
        }

        return $notes;
    }
}
