<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\Warehouse;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class WarehouseController extends Controller
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }


    // GET /api/warehouses/{id}/inventory
    public function inventory(Request $request, int $id): JsonResponse
    {
        $filters = $request->only(['name', 'price_min', 'price_max']);
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', config('inventory.per_page'));

        $cacheKey = $this->stockService->cacheKeyForWarehouseInventory($id, $filters, $page, $perPage);

        $result = Cache::remember($cacheKey, now()->addMinutes(60), function () use ($id, $filters, $perPage) {
            $q = InventoryItem::query()
                ->join('stocks', 'inventory_items.id', '=', 'stocks.inventory_item_id')
                ->where('stocks.warehouse_id', $id)
                ->select(['inventory_items.*', 'stocks.quantity']);

            if (!empty($filters['name'])) {
                $q->where('inventory_items.name', 'like', '%'.$filters['name'].'%');
            }

            if (!empty($filters['price_min'])) {
                $q->where('inventory_items.price', '>=', $filters['price_min']);
            }

            if (!empty($filters['price_max'])) {
                $q->where('inventory_items.price', '<=', $filters['price_max']);
            }

            return $q->orderBy('inventory_items.name')->paginate($perPage);
        });

        return $this->success(['result'=>$result]);
    }
}
