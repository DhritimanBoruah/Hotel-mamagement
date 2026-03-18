<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Factory::create();
        $rooms = Room::all();
        $customers = Customer::all();

        if ($rooms->isEmpty() || $customers->isEmpty()) {
            return;
        }

        $statuses = ['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'];
        $roomsForBookings = $rooms->shuffle()->take(10);

        foreach ($roomsForBookings as $room) {
            $checkIn = Carbon::today()->addDays($faker->numberBetween(-10, 20));
            $checkOut = (clone $checkIn)->addDays($faker->numberBetween(1, 5));

            Booking::create([
                'room_id' => $room->id,
                'customer_id' => $customers->random()->id,
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'status' => $faker->randomElement($statuses),
            ]);
        }
    }
}
