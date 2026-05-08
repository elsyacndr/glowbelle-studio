<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Staff>
 */
class StaffFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $specialists = ['Nail Art Specialist', 'Eyelash Specialist', 'Master Therapist', 'Premium Beautician'];

        return [
            'name' => fake()->name(),
            'specialist' => fake()->randomElement($specialists),
            'photo' => null,
            'working_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
            'working_start' => '09:00',
            'working_end' => '17:00',
        ];
    }
}
