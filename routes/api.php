<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\AuthController;

Route::post('login', [AuthController::class, 'login']);

// list/search inventory items
Route::get('inventory', [InventoryItemController::class, 'index']);

//get inventory for a specific warehouse.
Route::get('warehouses/{id}/inventory', [WarehouseController::class, 'inventory']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('stocks', [StockController::class, 'store']);
    Route::post('stock-transfers', [StockTransferController::class, 'store']);
    Route::post('logout', [AuthController::class, 'logout']);
});
