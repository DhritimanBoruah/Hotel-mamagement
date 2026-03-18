<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'Single', 'description' => 'Cozy room with a single bed.', 'base_rate' => 80, 'capacity' => 1],
            ['name' => 'Double', 'description' => 'Comfortable room with a double bed.', 'base_rate' => 120, 'capacity' => 2],
            ['name' => 'Deluxe', 'description' => 'Spacious room with premium amenities.', 'base_rate' => 180, 'capacity' => 2],
            ['name' => 'Suite', 'description' => 'Luxury suite with lounge area.', 'base_rate' => 260, 'capacity' => 3],
        ];

        foreach ($types as $type) {
            RoomType::updateOrCreate(
                ['name' => $type['name']],
                $type
            );
        }
    }
}
