<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Booking;
use App\Models\addproperties;
use App\Models\users;
use App\Helpers\BookingStatusManager;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BookingStatusManagerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_makes_property_unavailable_when_booking_is_created()
    {
        // Create a property with available status
        $property = addproperties::create([
            'owner_name' => 'Test Owner',
            'email' => 'owner@test.com',
            'apartment' => 'Test Apartment',
            'rental_type' => 'Long term rentals',
            'property_type' => 'Apartment & Condo',
            'location' => 'Test Location',
            'latitude' => 12.3456789,
            'longitude' => 12.3456789,
            'price' => 1000.00,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area' => 50,
            'status' => 'available'
        ]);

        // Create a client user
        $client = users::create([
            'name' => 'Test Client',
            'email' => 'client@test.com',
            'password' => bcrypt('password'),
            'role' => 'client'
        ]);

        // Create a booking
        $booking = Booking::create([
            'property_id' => $property->id,
            'client_id' => $client->id,
            'booking_id' => 'BK-TEST123',
            'move_in_date' => now()->addDays(10),
            'duration_months' => 6,
            'number_of_guests' => 2,
            'total_amount' => 6000.00,
            'deposit_amount' => 1200.00,
            'status' => 'pending',
            'payment_status' => 'pending'
        ]);

        // Refresh the property from database
        $property->refresh();

        // Assert that the property status is now unavailable
        $this->assertEquals('unavailable', $property->status);
    }

    /** @test */
    public function it_makes_property_available_when_booking_is_rejected()
    {
        // Create a property with unavailable status
        $property = addproperties::create([
            'owner_name' => 'Test Owner',
            'email' => 'owner@test.com',
            'apartment' => 'Test Apartment',
            'rental_type' => 'Long term rentals',
            'property_type' => 'Apartment & Condo',
            'location' => 'Test Location',
            'latitude' => 12.3456789,
            'longitude' => 12.3456789,
            'price' => 1000.00,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area' => 50,
            'status' => 'unavailable'
        ]);

        // Create a client user
        $client = users::create([
            'name' => 'Test Client',
            'email' => 'client@test.com',
            'password' => bcrypt('password'),
            'role' => 'client'
        ]);

        // Create a booking with pending status
        $booking = Booking::create([
            'property_id' => $property->id,
            'client_id' => $client->id,
            'booking_id' => 'BK-TEST123',
            'move_in_date' => now()->addDays(10),
            'duration_months' => 6,
            'number_of_guests' => 2,
            'total_amount' => 6000.00,
            'deposit_amount' => 1200.00,
            'status' => 'pending',
            'payment_status' => 'pending'
        ]);

        // Update booking status to rejected
        $booking->status = 'rejected';
        $booking->save();

        // Refresh the property from database
        $property->refresh();

        // Assert that the property status is now available
        $this->assertEquals('available', $property->status);
    }

    /** @test */
    public function it_makes_property_occupied_when_booking_is_confirmed()
    {
        // Create a property with unavailable status
        $property = addproperties::create([
            'owner_name' => 'Test Owner',
            'email' => 'owner@test.com',
            'apartment' => 'Test Apartment',
            'rental_type' => 'Long term rentals',
            'property_type' => 'Apartment & Condo',
            'location' => 'Test Location',
            'latitude' => 12.3456789,
            'longitude' => 12.3456789,
            'price' => 1000.00,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area' => 50,
            'status' => 'unavailable'
        ]);

        // Create a client user
        $client = users::create([
            'name' => 'Test Client',
            'email' => 'client@test.com',
            'password' => bcrypt('password'),
            'role' => 'client'
        ]);

        // Create a booking with reserved status
        $booking = Booking::create([
            'property_id' => $property->id,
            'client_id' => $client->id,
            'booking_id' => 'BK-TEST123',
            'move_in_date' => now()->addDays(10),
            'duration_months' => 6,
            'number_of_guests' => 2,
            'total_amount' => 6000.00,
            'deposit_amount' => 1200.00,
            'status' => 'reserved',
            'payment_status' => 'paid'
        ]);

        // Update booking status to confirmed
        $booking->status = 'confirmed';
        $booking->save();

        // Refresh the property from database
        $property->refresh();

        // Assert that the property status is now occupied
        $this->assertEquals('occupied', $property->status);
    }

    /** @test */
    public function it_makes_property_occupied_when_booking_is_active()
    {
        // Create a property with unavailable status
        $property = addproperties::create([
            'owner_name' => 'Test Owner',
            'email' => 'owner@test.com',
            'apartment' => 'Test Apartment',
            'rental_type' => 'Long term rentals',
            'property_type' => 'Apartment & Condo',
            'location' => 'Test Location',
            'latitude' => 12.3456789,
            'longitude' => 12.3456789,
            'price' => 1000.00,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area' => 50,
            'status' => 'unavailable'
        ]);

        // Create a client user
        $client = users::create([
            'name' => 'Test Client',
            'email' => 'client@test.com',
            'password' => bcrypt('password'),
            'role' => 'client'
        ]);

        // Create a booking with reserved status
        $booking = Booking::create([
            'property_id' => $property->id,
            'client_id' => $client->id,
            'booking_id' => 'BK-TEST123',
            'move_in_date' => now()->addDays(10),
            'duration_months' => 6,
            'number_of_guests' => 2,
            'total_amount' => 6000.00,
            'deposit_amount' => 1200.00,
            'status' => 'reserved',
            'payment_status' => 'paid'
        ]);

        // Update booking status to active
        $booking->status = 'active';
        $booking->save();

        // Refresh the property from database
        $property->refresh();

        // Assert that the property status is now occupied
        $this->assertEquals('occupied', $property->status);
    }
}