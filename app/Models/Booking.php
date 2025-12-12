<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\BookingStatusManager;
use App\Models\addproperties;
use App\Models\users;
class Booking extends Model
{
    protected $table = 'bookings';        // explicit table name
    protected $primaryKey = 'booking_id'; // tell Eloquent the real PK
    public $incrementing = true;          // it's an AUTO_INCREMENT column
    protected $keyType = 'int';           // integer PK

    protected $fillable = [
        'property_id',
        'client_id',
        'owner_id',
        'move_in_date',
        'duration_months',
        'number_of_guests',
        'contact_number',
        'special_requirements',
        'total_amount',
        'deposit_amount',
        'status',
        'payment_status',
        'payment_method',
        'payment_date',
        'payment_receipt',
        'payment_reference',
        'rejection_reason'
    ];

    protected $casts = [
        'move_in_date' => 'date',
        'payment_date' => 'datetime',
        'total_amount' => 'decimal:2',
        'deposit_amount' => 'decimal:2'
    ];

    // Store the original status for comparison
    protected $originalStatus;

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($booking) {
            // When a booking is created, make the property unavailable
            BookingStatusManager::makePropertyUnavailable($booking);
        });

        static::updating(function ($booking) {
            // Store the original status before updating
            $booking->originalStatus = $booking->getOriginal('status');
        });

        static::updated(function ($booking) {
            // If status has changed, update property status accordingly
            $oldStatus = $booking->originalStatus;
            $newStatus = $booking->status;
            
            if ($oldStatus !== $newStatus) {
                BookingStatusManager::updatePropertyStatus($booking, $oldStatus, $newStatus);
            }
        });
    }

    // Relationship with property
    public function property()
    {
        return $this->belongsTo(addproperties::class, 'property_id', 'property_id');
    }

    // Relationship with client (user)
    public function client()
    {
        return $this->belongsTo(users::class, 'client_id', 'user_id');
    }

    // Relationship with owner (user)
    public function owner()
    {
        return $this->belongsTo(users::class, 'owner_id', 'user_id');
    }
    
    /**
     * Calculate the end date of the booking
     *
     * @return \Carbon\Carbon
     */
    public function getEndDateAttribute()
    {
        // Fix: Include the move-in date as the first month by adding (duration_months - 1) months
        return $this->move_in_date->copy()->addMonths($this->duration_months - 1);
    }
    
    /**
     * Check if the booking has expired
     *
     * @return bool
     */
    public function isExpired()
    {
        return $this->getEndDateAttribute()->isPast() && 
               in_array($this->status, ['confirmed', 'active']);
    }
}