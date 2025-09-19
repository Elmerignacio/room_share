<?php

namespace App\Helpers;

use App\Models\Booking;
use App\Models\addproperties;

class BookingStatusManager
{
    /**
     * Update property status based on booking status
     * 
     * @param Booking $booking
     * @param string $oldStatus
     * @param string $newStatus
     * @return void
     */
    public static function updatePropertyStatus(Booking $booking, string $oldStatus, string $newStatus)
    {
        // Get the property associated with this booking
        $property = $booking->property;
        
        // If property is not loaded, try to fetch it directly
        if (!$property) {
            $property = addproperties::find($booking->property_id);
        }
        
        if (!$property) {
            return;
        }
        
        // Define status mappings
        $statusMap = [
            'pending' => 'unavailable',      // When booking is pending, property is unavailable
            'reserved' => 'unavailable',     // When booking is reserved, property is unavailable
            'confirmed' => 'occupied',       // When booking is confirmed, property is occupied
            'active' => 'occupied',          // When booking is active, property is occupied
            'rejected' => 'available',       // When booking is rejected, property becomes available
            'cancelled' => 'available',      // When booking is cancelled, property becomes available
            'completed' => 'available',      // When booking is completed, property becomes available
        ];
        
        // Update property status based on new booking status
        if (isset($statusMap[$newStatus])) {
            $property->status = $statusMap[$newStatus];
            $property->save();
        }
    }
    
    /**
     * Make property unavailable when a booking is created
     * 
     * @param Booking $booking
     * @return void
     */
    public static function makePropertyUnavailable(Booking $booking)
    {
        // Get the property associated with this booking
        $property = $booking->property;
        
        // If property is not loaded, try to fetch it directly
        if (!$property) {
            $property = addproperties::find($booking->property_id);
        }
        
        if ($property && $property->status === 'available') {
            $property->status = 'unavailable';
            $property->save();
        }
    }
    
    /**
     * Make property available when a booking is rejected or cancelled
     * 
     * @param Booking $booking
     * @return void
     */
    public static function makePropertyAvailable(Booking $booking)
    {
        // Get the property associated with this booking
        $property = $booking->property;
        
        // If property is not loaded, try to fetch it directly
        if (!$property) {
            $property = addproperties::find($booking->property_id);
        }
        
        if ($property && ($property->status === 'unavailable' || $property->status === 'occupied')) {
            $property->status = 'available';
            $property->save();
        }
    }
    
    /**
     * Make property occupied when a booking is confirmed
     * 
     * @param Booking $booking
     * @return void
     */
    public static function makePropertyOccupied(Booking $booking)
    {
        // Get the property associated with this booking
        $property = $booking->property;
        
        // If property is not loaded, try to fetch it directly
        if (!$property) {
            $property = addproperties::find($booking->property_id);
        }
        
        if ($property) {
            $property->status = 'occupied';
            $property->save();
        }
    }
}