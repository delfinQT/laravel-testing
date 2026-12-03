<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Laptop', 'Monitor', 'Keyboard', 'Mouse', 'Projector'])
                .' '.fake()->bothify('??-###'),
            'serial_number' => strtoupper(fake()->unique()->bothify('SN-########')),
            'category' => fake()->randomElement(['Computer', 'Peripheral', 'Network', 'Office']),
            'status' => fake()->randomElement(['available', 'in_use', 'repair']),
            'purchased_at' => fake()->dateTimeBetween('-3 years', 'now'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
