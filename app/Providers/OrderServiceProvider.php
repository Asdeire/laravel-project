<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\OrderServiceInterface;
use App\Services\OrderService;
use App\Services\MockOrderService;

class OrderServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind the interface to the concrete implementation
        $this->app->bind(OrderServiceInterface::class, OrderService::class);

        // To swap to the mock implementation, you would comment out the above line
        // and uncomment the line below:
        // $this->app->bind(OrderServiceInterface::class, MockOrderService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
