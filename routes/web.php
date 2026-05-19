<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('orders.dashboard');
});

Route::middleware(['auth', 'verified', \App\Http\Middleware\LogRequestDuration::class])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\OrderController::class, 'dashboard'])->name('dashboard');
        Route::get('/', [\App\Http\Controllers\OrderController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\OrderController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\OrderController::class, 'store'])
            ->middleware([\App\Http\Middleware\EnsureKitchenIsOpen::class])
            ->name('store');
        Route::get('/{order}', [\App\Http\Controllers\OrderController::class, 'show'])->name('show');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
