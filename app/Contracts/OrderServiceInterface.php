<?php

namespace App\Contracts;

interface OrderServiceInterface
{
    /**
     * Get paginated orders.
     *
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getPaginatedOrders(int $perPage = 15);

    /**
     * Create a new order.
     *
     * @param array $data
     * @return \App\Models\Order
     */
    public function createOrder(array $data);

    /**
     * Get statistics for the dashboard.
     *
     * @return array
     */
    public function getOrderStats();
}
