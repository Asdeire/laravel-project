<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;

class EloquentController extends Controller
{
    public function index()
    {
        return response()->json([
            'all' => Dish::all(),
            'active_top_10' => Dish::where('is_active', true)->orderBy('name')->take(10)->get(),
        ]);
    }

    public function show(int $id, Request $request)
    {
        return response()->json([
            'by_id' => Dish::findOrFail($id),
            'by_slug' => Dish::firstWhere('slug', $request->query('slug')),
        ]);
    }

    public function store(Request $request)
    {
        $payload = $request->all();
        if ($request->isMethod('get')) {
            $payload = [
                'category_id' => Dish::query()->value('category_id'),
                'name' => 'Auto Dish ' . now()->timestamp,
                'slug' => 'auto-dish-' . now()->timestamp,
                'price' => 250,
                'is_active' => true,
            ];
        }

        $data = validator($payload, [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:170', 'unique:dishes,slug'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ])->validate();

        $dishWithSave = new Dish($data);
        $dishWithSave->save();

        $dishWithCreate = Dish::create([
            ...$data,
            'slug' => $data['slug'] . '-copy-' . now()->timestamp,
            'name' => $data['name'] . ' Copy',
        ]);

        return response()->json([
            'saved' => $dishWithSave,
            'created' => $dishWithCreate,
        ], 201);
    }

    public function update(int $id, Request $request)
    {
        $payload = $request->all();
        if ($request->isMethod('get') && $payload === []) {
            $payload = [
                'price' => 300,
                'is_active' => true,
            ];
        }

        $data = validator($payload, [
            'name' => ['sometimes', 'string', 'max:150'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ])->validate();

        $dish = Dish::findOrFail($id);
        $dish->update($data);

        $massUpdated = Dish::where('category_id', $dish->category_id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        return response()->json([
            'updated_dish' => $dish->fresh(),
            'mass_updated_rows' => $massUpdated,
        ]);
    }

    public function destroy(int $id)
    {
        $dish = Dish::findOrFail($id);
        $single = $dish->delete();

        $ids = Dish::query()->latest('id')->take(2)->pluck('id')->all();
        $bulk = Dish::destroy($ids);

        return response()->json([
            'single_deleted' => $single,
            'bulk_deleted_count' => $bulk,
            'bulk_ids' => $ids,
        ]);
    }

    public function stats()
    {
        return response()->json([
            'count' => Dish::count(),
            'max_price' => Dish::max('price'),
            'avg_price' => Dish::avg('price'),
        ]);
    }

    public function bigData()
    {
        $chunkMax = $this->measurePeakMemory(function (): void {
            Dish::chunk(200, function ($chunk): void {
                foreach ($chunk as $dish) {
                    $dish->id;
                }
            });
        });

        $cursorMax = $this->measurePeakMemory(function (): void {
            foreach (Dish::cursor() as $dish) {
                $dish->id;
            }
        });

        $lazyMax = $this->measurePeakMemory(function (): void {
            foreach (Dish::lazy(200) as $dish) {
                $dish->id;
            }
        });

        return response()->json([
            'chunk_peak_memory' => $chunkMax,
            'cursor_peak_memory' => $cursorMax,
            'lazy_peak_memory' => $lazyMax,
        ]);
    }

    private function measurePeakMemory(callable $callback): int
    {
        gc_collect_cycles();
        $before = memory_get_peak_usage(true);
        $callback();

        return max(memory_get_peak_usage(true), $before);
    }
}
