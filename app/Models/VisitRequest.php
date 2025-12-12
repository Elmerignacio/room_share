<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitRequest extends Model
{
    protected $primaryKey = 'visit_request_id';
    
    protected $fillable = [
        'user_id',
        'property_id',
        'preferred_date',
        'preferred_time',
        'alternative_date',
        'alternative_time',
        'purpose_of_visit',
        'other_purpose',
        'additional_notes',
        'valid_id_path',
        'terms_agreed',
        'status'
    ];
    
    protected $casts = [
        'preferred_date' => 'date',
        'alternative_date' => 'date',
        'terms_agreed' => 'boolean',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    
    public function property()
    {
        return $this->belongsTo(addproperties::class, 'property_id', 'property_id');
    }
}