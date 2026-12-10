
<?php

use App\Http\Controllers\PosController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

// Coffee Shop POS
Route::get('/orders', [OrderController::class, 'index'])
    ->name('orders.index');

Route::post('/orders', [OrderController::class, 'store'])
    ->name('orders.store');

Route::get('/orders/{order}', [OrderController::class, 'show'])
    ->name('orders.show');
Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
    ->name('orders.updateStatus');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
Route::get('/pos', [PosController::class, 'index'])
    ->name('pos.index');
use App\Http\Controllers\ProductController;
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');