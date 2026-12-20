<?php

use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', fn () => redirect()->route(
        auth()->user()->isAdministration() ? 'admin.products.index' : 'inventory.index'
    ))->name('home');

    // Administration
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('products', ProductController::class)->except('show');
        Route::patch('products/{product}/toggle', [ProductController::class, 'toggle'])->name('products.toggle');

        Route::get('locations', [LocationController::class, 'index'])->name('locations.index');
        Route::post('locations', [LocationController::class, 'store'])->name('locations.store');
        Route::patch('locations/{location}/deactivate', [LocationController::class, 'deactivate'])->name('locations.deactivate');

        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::patch('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');

        Route::get('stock-allocation', [StockController::class, 'create'])->name('stock.create');
        Route::post('stock-allocation', [StockController::class, 'store'])->name('stock.store');
        Route::get('stock-ledger', [StockController::class, 'ledger'])->name('stock.ledger');
    });

    // Operational departments (Store, Lab, Ward, Pharmacy)
    Route::middleware('operational')->group(function () {
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory/{inventory}/distribute', [InventoryController::class, 'distribute'])->name('inventory.distribute');
        Route::post('/inventory/{inventory}/trash', [InventoryController::class, 'trash'])->name('inventory.trash');
    });
});
