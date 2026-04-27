<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $deluxe = \App\Models\RoomType::create([
            'name' => 'Deluxe Room',
            'slug' => 'deluxe-room',
            'description' => 'Experience luxury in our Deluxe Room, featuring a king-sized bed, city view, and premium amenities.',
            'price_per_night' => 150.00,
            'capacity' => 2,
            'amenities' => ['Free Wi-Fi', 'Mini Bar', 'Air Conditioning', 'Flat Screen TV'],
            'images' => ['/images/rooms/deluxe.png'],
            'meta_title' => 'Luxury Deluxe Room - Hotel Booking',
            'meta_description' => 'Book our premium deluxe room for a comfortable stay with high-end amenities.',
        ]);

        $suite = \App\Models\RoomType::create([
            'name' => 'Executive Suite',
            'slug' => 'executive-suite',
            'description' => 'Our Executive Suite offers spacious living areas, panoramic views, and exclusive access to the lounge.',
            'price_per_night' => 300.00,
            'capacity' => 4,
            'amenities' => ['Free Wi-Fi', 'Private Balcony', 'Kitchenette', 'Luxury Bathrobe'],
            'images' => ['/images/rooms/suite.png'],
            'meta_title' => 'Executive Suite - Luxury Hotel Stay',
            'meta_description' => 'Spacious executive suite with luxury features for a premium travel experience.',
        ]);

        // Seed individual rooms
        for ($i = 1; $i <= 5; $i++) {
            \App\Models\Room::create([
                'room_number' => '10' . $i,
                'room_type_id' => $deluxe->id,
                'status' => 'available',
            ]);
        }

        for ($i = 1; $i <= 3; $i++) {
            \App\Models\Room::create([
                'room_number' => '20' . $i,
                'room_type_id' => $suite->id,
                'status' => 'available',
            ]);
        }
    }
}
