<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientInquiryTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the owner user
        $owner = DB::table('users')->where('email', 'owner@test.com')->first();
        
        if (!$owner) {
            $this->command->error('Owner user not found. Please run TestPropertySeeder first.');
            return;
        }
        
        // Create a test client inquiry
        DB::table('messages')->insert([
            'user_id' => $owner->user_id, // Owner's user_id
            'name' => 'Test Client', // Client's name
            'message' => "New inquiry for property: Test Apartment\nLocation: Test Location\nFrom: Test Client (client@test.com)\nMobile: 123-456-7890\nMessage: I'm interested in this property. Please provide more details.",
            'sender_type' => 'client',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a test owner reply
        DB::table('messages')->insert([
            'user_id' => $owner->user_id, // Owner's user_id
            'name' => 'Test Client', // Client's name
            'message' => 'Thank you for your inquiry. I\'d be happy to provide more details. The property is available immediately and the lease terms are flexible.',
            'sender_type' => 'owner_reply_to_client',
            'is_read' => false,
            'created_at' => now()->addMinutes(5),
            'updated_at' => now()->addMinutes(5),
        ]);

        $this->command->info('Test client inquiry data seeded successfully!');
    }
}