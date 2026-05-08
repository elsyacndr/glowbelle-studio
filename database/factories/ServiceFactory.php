<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Nailart', 'Eyelash', 'Nail Extension', 'Lash Lift'];
        $services = [
            'Nailart' => ['French Manicure', 'Gel Nails', 'Ombre Nails', 'Glitter Nails', '3D Nails'],
            'Eyelash' => ['Classic Lash', 'Volume Lash', 'Mega Volume', 'Hybrid Lash'],
            'Nail Extension' => ['Acrylic Nails', 'Gel Extension', 'Soft Gel'],
            'Lash Lift' => ['Standard Lash Lift', 'Premium Lash Lift'],
        ];

        $category = $this->faker->randomElement($categories);
        $serviceName = $this->faker->randomElement($services[$category]);

        return [
            'name' => $serviceName,
            'category' => $category,
            'price' => fake()->randomElement([50000, 75000, 100000, 125000, 150000, 175000, 200000, 250000, 300000, 350000, 400000, 500000]),
            'duration' => fake()->numberBetween(30, 180),
            'description' => fake()->sentence(10),
            'image' => null,
        ];
    }
}
