<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TestInquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a test property owner
        $ownerId = DB::table('users')->insertGetId([
            'name' => 'Test Property Owner',
            'email' => 'testowner@example.com',
            'password' => Hash::make('password'),
            'role' => 'landlord',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a test property
        $propertyId = DB::table('addproperties')->insertGetId([
            'owner_name' => 'Test Property Owner',
            'email' => 'testowner@example.com',
            'apartment' => 'Beautiful Test Apartment',
            'location' => 'Test Location, City',
            'latitude' => 12.3456,
            'longitude' => 78.9012,
            'rental_type' => 'Long term rentals',
            'property_type' => 'Apartment & Condo',
            'price' => 15000,
            'bedrooms' => 2,
            'bathrooms' => 2,
            'area' => 80,
            'description' => 'A beautiful test apartment with modern amenities.',
            'status' => 'available',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a test client inquiry
        DB::table('messages')->insert([
            'email' => 'testowner@example.com', // Owner's email as recipient
            'name' => 'Test Client', // Client's name
            'message' => "New inquiry for property: Beautiful Test Apartment\nLocation: Test Location, City\nFrom: Test Client (testclient@example.com)\nMobile: 987-654-3210\nMessage: I'm very interested in this property. Could you please provide more details about the lease terms?",
            'sender_type' => 'client', // Client inquiry
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Test data seeded successfully!');
    }
}