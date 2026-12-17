<?php
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
Route::get('/products', [ProductController::class, 'index']);

Route::get('/products/create', [ProductController::class, 'create']);
Route::get('/', [DashboardController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::get('/stock-movements/create', [StockMovementController::class, 'create']);
Route::post('/stock-movements', [StockMovementController::class, 'store']);
Route::get('/stock-movements', [StockMovementController::class, 'index']);