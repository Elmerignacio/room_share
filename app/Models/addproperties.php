<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class addproperties extends Model
{
    // Specify the primary key
    protected $primaryKey = 'property_id';
    
    // Specify that the primary key is not auto-incrementing (it is, but we need to be explicit)
    public $incrementing = true;
    
    // Specify the key type
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'owner_name',
        'apartment',
        'rental_type',
        'property_type',
        'location',
        'latitude',
        'longitude',
        'available_date',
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
        'price' => 'decimal:2',
        'available_date' => 'date'
    ];

    // Define relationship with bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'property_id', 'property_id');
    }
    
    // Define relationship with owner (user)
    public function owner()
    {
        return $this->belongsTo(users::class, 'user_id', 'user_id');
    }
    
    // Define relationship with applications
    public function applications()
    {
        return $this->hasMany(Application::class, 'property_id', 'property_id');
    }
}