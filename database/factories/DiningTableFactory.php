<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DiningTable>
 */
class DiningTableFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'number' => fake()->unique()->numberBetween(1, 500),
            'seats' => fake()->randomElement([2, 2, 4, 4, 6, 8]),
            'location' => fake()->randomElement(['hall A', 'hall B', 'terrace', 'vip']),
            'is_active' => fake()->boolean(85),
            'responsible_employee_id' => null,
        ];
    }
}
