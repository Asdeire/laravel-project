<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dish>
 */
class DishFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucfirst(fake()->words(2, true));

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => fake()->unique()->slug(),
            'price' => fake()->randomFloat(2, 60, 850),
            'is_active' => fake()->boolean(90),
        ];
    }
}
