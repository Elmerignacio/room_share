<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PropertyLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('addproperties')->insert([
            'owner_name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'apartment' => 'Sunset Apartments',
            'rental_type' => 'Long Term',
            'property_type' => 'Apartment',
            'location' => 'Downtown Gingoog City',
            'latitude' => 8.8500000,
            'longitude' => 125.0900000,
            'price' => 15000.00,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area' => 85,
            'images' => json_encode(['property1.jpg', 'property2.jpg']),
            'description' => 'Beautiful apartment with a view of the city. Recently renovated with modern amenities.',
            'status' => 'available',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}