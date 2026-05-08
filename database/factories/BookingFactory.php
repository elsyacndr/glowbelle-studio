<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\User;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'staff_id' => Staff::factory(),
            'booking_date' => fake()->dateTimeBetween('+1 days', '+30 days')->format('Y-m-d'),
            'booking_time' => fake()->time('H:i'),
            'status' => fake()->randomElement(['pending', 'waiting verification', 'approved', 'rejected', 'completed', 'cancelled']),
            'notes' => fake()->optional()->sentence(),
            'dp_proof' => null,
            'estimated_price' => fake()->randomElement([50000, 75000, 100000, 150000, 200000, 250000, 300000, 350000, 400000, 500000]),
            'payment_method' => fake()->randomElement(['cash', 'bank transfer', 'credit card']),
        ];
    }
}
