<?php

namespace App\Services;

use App\Contracts\OrderServiceInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class MockOrderService implements OrderServiceInterface
{
    public function getPaginatedOrders(int $perPage = 15)
    {
        $items = [
            (object) [
                'id' => 1,
                'employee' => (object) ['name' => 'John Doe'],
                'table' => (object) ['number' => '1'],
                'dish' => (object) ['name' => 'Burger'],
                'quantity' => 2,
                'unit_price' => 10.50,
                'status' => 'new',
                'created_at' => now(),
            ]
        ];

        return new LengthAwarePaginator($items, count($items), $perPage);
    }

    public function createOrder(array $data)
    {
        return (object) [
            'id' => 999,
            'employee_id' => $data['employee_id'],
            'table_id' => $data['table_id'],
            'dish_id' => $data['dish_id'],
            'quantity' => $data['quantity'] ?? 1,
            'unit_price' => $data['unit_price'],
            'status' => 'new',
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function getOrderStats()
    {
        return [
            'total_orders' => 150,
            'new_orders' => 12,
            'total_revenue' => 3500.75,
        ];
    }
}
