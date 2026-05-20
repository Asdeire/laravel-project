<?php

namespace App\Services;

use App\Contracts\OrderServiceInterface;
use App\Models\Order;
use App\Events\OrderCreated;

class OrderService implements OrderServiceInterface
{
    public function getPaginatedOrders(int $perPage = 15)
    {
        return Order::with(['employee', 'table', 'dish'])->latest()->paginate($perPage);
    }

    public function createOrder(array $data)
    {
        $order = Order::create([
            'employee_id' => $data['employee_id'],
            'table_id' => $data['table_id'],
            'dish_id' => $data['dish_id'],
            'quantity' => $data['quantity'] ?? 1,
            'unit_price' => $data['unit_price'],
            'status' => 'new',
        ]);

        // Dispatch the OrderCreated event
        event(new OrderCreated($order));

        return $order;
    }

    public function getOrderStats()
    {
        return [
            'total_orders' => Order::count(),
            'new_orders' => Order::where('status', 'new')->count(),
            'total_revenue' => Order::sum(\Illuminate\Support\Facades\DB::raw('quantity * unit_price')),
        ];
    }
}
