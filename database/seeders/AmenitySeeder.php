<?php

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    public function run(): void
    {
        $amenities = [
            ['name' => 'WiFi', 'icon' => 'wifi'],
            ['name' => 'Parking', 'icon' => 'car'],
            ['name' => 'Air Conditioning', 'icon' => 'wind'],
            ['name' => 'Heating', 'icon' => 'thermometer'],
            ['name' => 'Swimming Pool', 'icon' => 'waves'],
            ['name' => 'Gym', 'icon' => 'dumbbell'],
            ['name' => 'Elevator', 'icon' => 'arrow-up'],
            ['name' => 'Security', 'icon' => 'shield'],
            ['name' => 'Garden', 'icon' => 'tree'],
            ['name' => 'Balcony', 'icon' => 'home'],
            ['name' => 'Laundry', 'icon' => 'shirt'],
            ['name' => 'Dishwasher', 'icon' => 'utensils'],
            ['name' => 'Microwave', 'icon' => 'zap'],
            ['name' => 'Refrigerator', 'icon' => 'package'],
            ['name' => 'TV', 'icon' => 'tv'],
            ['name' => 'Pet Friendly', 'icon' => 'paw-print'],
            ['name' => 'Wheelchair Accessible', 'icon' => 'accessibility'],
            ['name' => 'Fireplace', 'icon' => 'flame'],
            ['name' => 'Storage', 'icon' => 'archive'],
            ['name' => 'Terrace', 'icon' => 'sun'],
        ];

        foreach ($amenities as $amenity) {
            Amenity::create($amenity);
        }
    }
}