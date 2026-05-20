<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Dish;
use App\Models\Employee;

class RelationshipController extends Controller
{
    public function relatedModel()
    {
        $product = Dish::query()->firstOrFail();
        $employee = Employee::query()->has('responsibleTable')->firstOrFail();

        return response()->json([
            'dish_with_category' => $product->load('category'),
            'employee_profile_like_table' => $employee->load('responsibleTable'),
        ]);
    }

    public function relatedCollection()
    {
        $category = Category::query()->firstOrFail();
        $employee = Employee::query()->firstOrFail();

        return response()->json([
            'category_dishes' => $category->dishes,
            'employee_orders' => $employee->orders,
        ]);
    }

    public function eagerLoading()
    {
        return response()->json([
            'dishes' => Dish::with('category')->get(),
            'employees' => Employee::with(['responsibleTable', 'orders.dish'])->get(),
        ]);
    }

    public function filterThroughRelations()
    {
        $usersWithOrders = Employee::has('orders')->get();
        $productsByCategory = Dish::whereHas('category', function ($query): void {
            $query->where('is_active', true);
        })->get();

        return response()->json([
            'employees_with_orders' => $usersWithOrders,
            'dishes_in_active_categories' => $productsByCategory,
        ]);
    }

    public function aggregates()
    {
        return response()->json(Employee::withCount('orders')->get());
    }

    public function createRelated()
    {
        $employee = Employee::query()->firstOrFail();
        $table = $employee->responsibleTable()->first();
        $category = Category::query()->firstOrFail();
        $dish = Dish::factory()->create(['category_id' => $category->id]);

        $order = $employee->orders()->create([
            'table_id' => $table?->id ?? DiningTable::query()->inRandomOrder()->firstOrFail()->id,
            'dish_id' => $dish->id,
            'quantity' => 2,
            'unit_price' => $dish->price,
            'status' => 'new',
        ]);

        $savedDishes = $category->dishes()->saveMany([
            new Dish([
                'name' => 'Chef Special ' . now()->timestamp,
                'slug' => 'chef-special-' . now()->timestamp,
                'price' => 299.99,
                'is_active' => true,
            ]),
            new Dish([
                'name' => 'Chef Dessert ' . now()->timestamp,
                'slug' => 'chef-dessert-' . now()->timestamp,
                'price' => 189.99,
                'is_active' => true,
            ]),
        ]);

        return response()->json([
            'created_order' => $order,
            'saved_many_count' => count($savedDishes),
        ], 201);
    }
}
