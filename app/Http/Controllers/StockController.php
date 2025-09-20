<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockRequest;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;

class StockController extends Controller
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    // POST /api/stocks
    public function store(StoreStockRequest $request): JsonResponse
    {
        $data = $request->validated();

        $stock = $this->stockService->increase(
            $data['warehouse_id'],
            $data['inventory_item_id'],
            (int) $data['quantity']
        );
        return $this->success(['stock'=>$stock],'stock created successfully',201);
    }

}
