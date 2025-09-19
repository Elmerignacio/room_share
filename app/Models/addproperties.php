<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class addproperties extends Model
{
    protected $fillable = [
        'owner_name',
        'email',
        'apartment',
        'rental_type',
        'property_type',
        'location',
        'latitude',
        'longitude',
        'price',
        'bedrooms',
        'bathrooms',
        'area',
        'images',
        'description',
        'gcash_qr_code',
        'gcash_account_name',
        'gcash_account_number',
        'status'
    ];

    protected $casts = [
        'images' => 'array',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'price' => 'decimal:2'
    ];

    // Define relationship with bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'property_id');
    }
}
