<?php

use App\Http\Controllers\EloquentController;
use App\Http\Controllers\QueryBuilderController;
use App\Http\Controllers\RelationshipController;
use App\Models\DiningTable;
use App\Models\Dish;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/raw-demo', function () {
    DB::statement('CREATE TABLE IF NOT EXISTS log_entries (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        message TEXT NOT NULL,
        created_at DATETIME NOT NULL
    )');

    DB::unprepared("INSERT INTO log_entries (message, created_at) VALUES ('Raw demo started', datetime('now'))");

    $rows = DB::select(
        'select * from dishes where price > ? order by price desc limit 5',
        [100]
    );

    $oneDishId = Dish::query()->value('id');
    $one = $oneDishId
        ? DB::select('select * from dishes where id = :id', ['id' => $oneDishId])
        : [];

    $inserted = DB::insert(
        'insert into dishes (category_id, name, slug, price, is_active, created_at, updated_at)
         values (?, ?, ?, ?, ?, datetime("now"), datetime("now"))',
        [
            Dish::query()->value('category_id') ?? 1,
            'Raw SQL Dish',
            'raw-sql-dish-' . now()->timestamp,
            199.99,
            1,
        ]
    );

    $updated = DB::update(
        'update dishes set price = ? where id = ?',
        [149.99, $oneDishId ?? 0]
    );

    $deleted = DB::delete('delete from dishes where price < ?', [50]);

    $transactionResult = DB::transaction(function () {
        $employee = Employee::query()->inRandomOrder()->firstOrFail();
        $table = DiningTable::query()->inRandomOrder()->firstOrFail();
        $dish = Dish::query()->inRandomOrder()->firstOrFail();

        $orderId = DB::table('orders')->insertGetId([
            'employee_id' => $employee->id,
            'table_id' => $table->id,
            'dish_id' => $dish->id,
            'quantity' => 1,
            'unit_price' => $dish->price,
            'status' => 'new',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::update('update tables set is_active = ? where id = ?', [0, $table->id]);

        return [
            'created_order_id' => $orderId,
            'updated_table_id' => $table->id,
        ];
    });

    return response()->json([
        'statement_and_unprepared' => 'ok',
        'select_positional' => $rows,
        'select_named' => $one,
        'inserted' => $inserted,
        'updated_rows' => $updated,
        'deleted_rows' => $deleted,
        'transaction' => $transactionResult,
    ]);
});

Route::prefix('qb')->controller(QueryBuilderController::class)->group(function () {
    Route::get('/all', 'all');
    Route::get('/filter', 'filter');
    Route::get('/selected-columns', 'selectedColumns');
    Route::get('/paginated', 'paginated');
    Route::get('/aggregates', 'aggregates');
    Route::get('/join-inner', 'joinInner');
    Route::get('/join-left', 'joinLeft');
    Route::get('/join-right', 'joinRight');
    Route::get('/insert-update-delete', 'insertUpdateDelete');
});

Route::prefix('eq')->controller(EloquentController::class)->group(function () {
    Route::get('/index', 'index');
    Route::get('/show/{id}', 'show');
    Route::match(['GET', 'POST'], '/store', 'store');
    Route::match(['GET', 'PUT', 'PATCH'], '/update/{id}', 'update');
    Route::match(['GET', 'DELETE'], '/destroy/{id}', 'destroy');
    Route::get('/stats', 'stats');
    Route::get('/big-data', 'bigData');
});

Route::prefix('rel')->controller(RelationshipController::class)->group(function () {
    Route::get('/related-model', 'relatedModel');
    Route::get('/related-collection', 'relatedCollection');
    Route::get('/eager-loading', 'eagerLoading');
    Route::get('/filter-through-relations', 'filterThroughRelations');
    Route::get('/aggregates', 'aggregates');
    Route::match(['GET', 'POST'], '/create-related', 'createRelated');
});
