<?php

namespace Database\Factories;

use App\Models\DiningTable;
use App\Models\Dish;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 5);
        $unitPrice = fake()->randomFloat(2, 60, 850);

        return [
            'employee_id' => Employee::factory(),
            'table_id' => DiningTable::factory(),
            'dish_id' => Dish::factory(),
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'status' => fake()->randomElement(['new', 'in_progress', 'served', 'cancelled']),
            'served_at' => fake()->optional(0.6)->dateTimeBetween('-7 days', 'now'),
        ];
    }
}
