<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Payment;
use Faker\Factory;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Factory::create();
        $bookings = Booking::all();

        if ($bookings->isEmpty()) {
            return;
        }

        $statuses = ['unpaid', 'partial', 'paid', 'refunded'];

        foreach ($bookings->take(10) as $booking) {
            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $faker->numberBetween(80, 500),
                'status' => $faker->randomElement($statuses),
                'method' => $faker->randomElement(['card', 'cash', 'upi', 'bank_transfer']),
                'reference' => strtoupper($faker->bothify('PAY-####??')),
            ]);
        }
    }
}
