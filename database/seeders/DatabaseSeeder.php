<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Dish;
use App\Models\Employee;
use App\Models\Order;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = Category::factory()->count(8)->create();
        $employees = Employee::factory()->count(16)->create();
        $tables = DiningTable::factory()->count(14)->create();

        // One-to-one demonstration: assign one responsible employee per table.
        $tables->each(function (DiningTable $table, int $index) use ($employees): void {
            $table->update([
                'responsible_employee_id' => $employees[$index % $employees->count()]->id,
            ]);
        });

        $dishes = collect();
        foreach ($categories as $category) {
            $dishes = $dishes->merge(
                Dish::factory()->count(fake()->numberBetween(6, 10))->create([
                    'category_id' => $category->id,
                ])
            );
        }

        for ($i = 0; $i < 120; $i++) {
            $dish = $dishes->random();

            Order::create([
                'employee_id' => $employees->random()->id,
                'table_id' => $tables->random()->id,
                'dish_id' => $dish->id,
                'quantity' => fake()->numberBetween(1, 5),
                'unit_price' => $dish->price,
                'status' => fake()->randomElement(['new', 'in_progress', 'served', 'cancelled']),
                'served_at' => fake()->optional(0.7)->dateTimeBetween('-10 days', 'now'),
            ]);
        }
    }
}
