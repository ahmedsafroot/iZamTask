<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockTransferRequest;
use App\Models\Stock;
use App\Models\StockTransfer;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTransferController extends Controller
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    // POST /api/stock-transfers
    public function store(StoreStockTransferRequest $request): JsonResponse
    {
        $data = $request->validated();
        $stock = Stock::where('warehouse_id', $data['from_warehouse_id'])
            ->where('inventory_item_id', $data['inventory_item_id'])
            ->firstOrFail();
        if($stock->quantity<$data['quantity']){
            return $this->error('quantity not available',400,['quantity'=>'quantity not available']);
        }
        // perform in a transaction: decrease then increase
        DB::transaction(function () use ($data) {
            $this->stockService->decrease((int)$data['from_warehouse_id'], (int)$data['inventory_item_id'], (int)$data['quantity']);
            $this->stockService->increase((int)$data['to_warehouse_id'], (int)$data['inventory_item_id'], (int)$data['quantity']);

            StockTransfer::create([
                'from_warehouse_id' => $data['from_warehouse_id'],
                'to_warehouse_id' => $data['to_warehouse_id'],
                'inventory_item_id' => $data['inventory_item_id'],
                'quantity' => $data['quantity'],
                'user_id' => auth()->id(),
            ]);
        });
        return $this->success([],'Transfer completed successfully');
    }

}
