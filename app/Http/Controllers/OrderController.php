<?php

namespace App\Http\Controllers;

use App\Contracts\OrderServiceInterface;
use App\Models\Order;
use App\Models\Employee;
use App\Models\DiningTable;
use App\Models\Dish;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Jobs\ProcessOrderReport;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderServiceInterface $orderService)
    {
        $this->orderService = $orderService;
    }

    public function dashboard()
    {
        return Inertia::render('Orders/Dashboard', [
            'stats' => $this->orderService->getOrderStats(),
        ]);
    }

    public function index()
    {
        return Inertia::render('Orders/Index', [
            'orders' => $this->orderService->getPaginatedOrders(10),
        ]);
    }

    public function create()
    {
        return Inertia::render('Orders/Form', [
            'employees' => Employee::all(),
            'tables' => DiningTable::all(),
            'dishes' => Dish::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'table_id' => 'required|exists:tables,id',
            'dish_id' => 'required|exists:dishes,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $order = $this->orderService->createOrder($validated);

        // Dispatch background job
        ProcessOrderReport::dispatch($order)->delay(now()->addSeconds(5));

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load(['employee', 'table', 'dish']);
        return Inertia::render('Orders/Show', [
            'order' => $order,
        ]);
    }
}
