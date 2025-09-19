<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ClientInquiryTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a test client user
        $clientId = DB::table('users')->insertGetId([
            'name' => 'Test Client',
            'email' => 'client@test.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'contact_number' => '123-456-7890',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a test owner user
        $ownerId = DB::table('users')->insertGetId([
            'name' => 'Test Owner',
            'email' => 'owner@test.com',
            'password' => Hash::make('password'),
            'role' => 'landlord',
            'contact_number' => '098-765-4321',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a test property
        $propertyId = DB::table('addproperties')->insertGetId([
            'owner_name' => 'Test Owner',
            'email' => 'owner@test.com',
            'apartment' => 'Test Apartment',
            'location' => 'Test Location',
            'latitude' => 12.3456,
            'longitude' => 78.9012,
            'available_date' => now()->toDateString(),
            'rental_type' => 'Long term rentals',
            'property_type' => 'Apartment & Condo',
            'price' => 1000,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area' => 100,
            'images' => json_encode([]),
            'description' => 'This is a test property for inquiry testing',
            'status' => 'available',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a test client inquiry
        DB::table('messages')->insert([
            'email' => 'owner@test.com', // Owner's email
            'name' => 'Test Client', // Client's name
            'message' => "New inquiry for property: Test Apartment\nLocation: Test Location\nFrom: Test Client (client@test.com)\nMobile: 123-456-7890\nMessage: I'm interested in this property. Please provide more details.",
            'sender_type' => 'client',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a test owner reply
        DB::table('messages')->insert([
            'email' => 'client@test.com', // Client's email
            'name' => 'Test Client', // Client's name
            'message' => 'Thank you for your inquiry. I\'d be happy to provide more details. The property is available immediately and the lease terms are flexible.',
            'sender_type' => 'owner',
            'is_read' => false,
            'created_at' => now()->addMinutes(5),
            'updated_at' => now()->addMinutes(5),
        ]);

        $this->command->info('Test client inquiry data seeded successfully!');
    }
}