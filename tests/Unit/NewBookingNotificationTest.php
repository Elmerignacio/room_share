<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;

class NewBookingNotificationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_new_booking_notification()
    {
        // Create a test user (property owner)
        $ownerEmail = 'owner@example.com';
        DB::table('users')->insert([
            'name' => 'Test Owner',
            'email' => $ownerEmail,
            'password' => bcrypt('password'),
            'role' => 'landlord',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Prepare test data
        $propertyData = [
            'id' => 1,
            'apartment' => 'Test Apartment',
            'location' => 'Test Location'
        ];

        $bookingData = [
            'booking_id' => 'BK-TEST123',
            'move_in_date' => '2025-10-01',
            'duration_months' => 6,
            'number_of_guests' => 2,
            'total_amount' => 60000,
            'deposit_amount' => 12000,
            'contact_number' => '09123456789'
        ];

        // Create notification
        $result = NotificationHelper::createNewBookingNotification($ownerEmail, $propertyData, $bookingData);

        // Assert that notification was created
        $this->assertTrue($result);

        // Check that notification exists in database
        $notification = DB::table('notifications')
            ->where('user_email', $ownerEmail)
            ->where('type', 'new_booking')
            ->first();

        $this->assertNotNull($notification);
        $this->assertEquals('New Booking Request! 📅', $notification->title);
        $this->assertStringContainsString('Test Apartment', $notification->message);
        $this->assertStringContainsString('BK-TEST123', $notification->message);

        // Check that data was stored correctly
        $data = json_decode($notification->data, true);
        $this->assertEquals('Test Apartment', $data['property_name']);
        $this->assertEquals('BK-TEST123', $data['booking_id']);
    }
}