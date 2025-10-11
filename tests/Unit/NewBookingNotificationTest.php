<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Helpers\NotificationHelper;
use App\Models\Booking;
use App\Models\addproperties;
use App\Models\users;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;

class NewBookingNotificationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_new_booking_notification()
    {
        // Create a property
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
            'property_id' => $property->property_id,
            'client_id' => $client->user_id,
            'move_in_date' => now()->addDays(10),
            'duration_months' => 6,
            'number_of_guests' => 2,
            'total_amount' => 6000.00,
            'deposit_amount' => 1200.00,
            'status' => 'pending',
            'payment_status' => 'pending'
        ]);

        // Prepare test data
        $propertyData = [
            'id' => $property->property_id,
            'apartment' => 'Test Apartment',
            'location' => 'Test Location'
        ];

        $bookingData = $booking->toArray();

        // Create notification
        $result = NotificationHelper::createNewBookingNotification($client->user_id, $propertyData, $bookingData);

        // Assert that notification was created
        $this->assertTrue($result);

        // Check that notification exists in database
        $notification = DB::table('notifications')
            ->where('user_id', $client->user_id)
            ->where('type', 'new_booking')
            ->first();

        $this->assertNotNull($notification);
        $this->assertEquals('New Booking Request! 📅', $notification->title);
        $this->assertStringContainsString('Test Apartment', $notification->message);

        // Check that data was stored correctly
        $data = json_decode($notification->data, true);
        $this->assertEquals('Test Apartment', $data['property_name']);
        $this->assertEquals($booking->booking_id, $data['booking_id']);
    }
}