<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class users extends Model
{
    // Specify the primary key
    protected $primaryKey = 'user_id';
    
    // Specify that the primary key is auto-incrementing
    public $incrementing = true;
    
    // Specify the key type
    protected $keyType = 'int';
    
    // Define relationship with properties
    public function properties()
    {
        return $this->hasMany(addproperties::class, 'user_id', 'user_id');
    }
    
    // Define relationship with bookings as client
    public function clientBookings()
    {
        return $this->hasMany(Booking::class, 'client_id', 'user_id');
    }
    
    // Define relationship with bookings as owner
    public function ownerBookings()
    {
        return $this->hasMany(Booking::class, 'owner_id', 'user_id');
    }
    
    // Define relationship with applications
    public function applications()
    {
        return $this->hasMany(Application::class, 'user_id', 'user_id');
    }
}