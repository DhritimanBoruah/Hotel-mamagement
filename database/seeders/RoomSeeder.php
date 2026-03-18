<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Faker\Factory;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Factory::create();
        $roomTypes = RoomType::all();

        if ($roomTypes->isEmpty()) {
            return;
        }

        $statuses = ['available', 'occupied', 'maintenance', 'cleaning'];

        for ($i = 1; $i <= 20; $i++) {
            $type = $roomTypes->random();
            $baseRate = (float) $type->base_rate;
            $price = $baseRate + $faker->numberBetween(0, 80);

            Room::updateOrCreate(
                ['number' => str_pad((string) (100 + $i), 3, '0', STR_PAD_LEFT)],
                [
                    'room_type_id' => $type->id,
                    'price' => $price,
                    'capacity' => $type->capacity,
                    'status' => $faker->randomElement($statuses),
                    'is_active' => true,
                ]
            );
        }
    }
}
