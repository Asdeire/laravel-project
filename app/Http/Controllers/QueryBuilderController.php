<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class QueryBuilderController extends Controller
{
    public function all()
    {
        return response()->json(DB::table('dishes')->get());
    }

    public function filter()
    {
        $rows = DB::table('dishes')
            ->where('is_active', true)
            ->orWhere('price', '<', 100)
            ->whereIn('category_id', DB::table('categories')->pluck('id')->take(3))
            ->whereBetween('price', [80, 600])
            ->get();

        return response()->json($rows);
    }

    public function selectedColumns()
    {
        $rows = DB::table('dishes')
            ->select('name', 'price as cost', 'is_active as available')
            ->orderBy('name')
            ->get();

        return response()->json($rows);
    }

    public function paginated()
    {
        return response()->json(DB::table('orders')->orderByDesc('id')->paginate(10));
    }

    public function aggregates()
    {
        return response()->json([
            'count' => DB::table('dishes')->count(),
            'sum' => DB::table('dishes')->sum('price'),
            'avg' => DB::table('dishes')->avg('price'),
            'min' => DB::table('dishes')->min('price'),
            'max' => DB::table('dishes')->max('price'),
        ]);
    }

    public function joinInner()
    {
        $rows = DB::table('orders')
            ->join('employees', 'employees.id', '=', 'orders.employee_id')
            ->join('dishes', 'dishes.id', '=', 'orders.dish_id')
            ->join('tables', 'tables.id', '=', 'orders.table_id')
            ->select(
                'orders.id as order_id',
                'employees.name as employee',
                'tables.number as table_number',
                DB::raw('SUM(orders.quantity * orders.unit_price) as total')
            )
            ->groupBy('orders.id', 'employees.name', 'tables.number')
            ->orderByDesc('total')
            ->get();

        return response()->json($rows);
    }

    public function joinLeft()
    {
        $rows = DB::table('categories')
            ->leftJoin('dishes', 'dishes.category_id', '=', 'categories.id')
            ->select(
                'categories.id',
                'categories.name',
                DB::raw('COUNT(dishes.id) as dishes_count')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('categories.name')
            ->get();

        return response()->json($rows);
    }

    public function joinRight()
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            // SQLite fallback: equivalent result set for category coverage.
            $rows = DB::table('categories')
                ->leftJoin('dishes', 'dishes.category_id', '=', 'categories.id')
                ->select(
                    'categories.id',
                    'categories.name',
                    DB::raw('COUNT(dishes.id) as dishes_count')
                )
                ->groupBy('categories.id', 'categories.name')
                ->orderBy('categories.name')
                ->get();

            return response()->json([
                'note' => 'SQLite fallback used instead of rightJoin.',
                'data' => $rows,
            ]);
        }

        $rows = DB::table('dishes')
            ->rightJoin('categories', 'dishes.category_id', '=', 'categories.id')
            ->select(
                'categories.id',
                'categories.name',
                DB::raw('COUNT(dishes.id) as dishes_count')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('categories.name')
            ->get();

        return response()->json($rows);
    }

    public function insertUpdateDelete()
    {
        $inserted = DB::table('categories')->insert([
            'name' => 'Temp Category',
            'slug' => 'temp-category-' . now()->timestamp,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $activeDishId = DB::table('dishes')->where('is_active', true)->value('id');
        $updated = DB::table('dishes')
            ->where('id', $activeDishId)
            ->update(['is_active' => false, 'updated_at' => now()]);

        $deleted = DB::table('orders')
            ->where('status', 'cancelled')
            ->where('created_at', '<', now()->subDays(3))
            ->delete();

        return response()->json([
            'inserted' => $inserted,
            'updated' => $updated,
            'deleted' => $deleted,
        ]);
    }
}
