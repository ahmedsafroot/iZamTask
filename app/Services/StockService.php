<?php

namespace App\Services;

use App\Events\LowStockDeducted;
use App\Models\Stock;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StockService
{
    // incremented cache version key per warehouse
    protected function versionKey(int $warehouseId): string
    {
        return "warehouse:{$warehouseId}:inventory_version";
    }

    protected function bumpVersion(int $warehouseId): void
    {
        // increment version for invalidation
        Cache::increment($this->versionKey($warehouseId));
    }

    protected function getVersion(int $warehouseId): int
    {
        return (int) Cache::get($this->versionKey($warehouseId), 1);
    }

    /**
     * Increase quantity for item in warehouse
     */
    public function increase(int $warehouseId, int $inventoryItemId, int $quantity): Stock
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Quantity must be positive');
        }

        return DB::transaction(function () use ($warehouseId, $inventoryItemId, $quantity) {
            $stock = Stock::firstOrCreate(
                ['warehouse_id' => $warehouseId, 'inventory_item_id' => $inventoryItemId],
                ['quantity' => 0]
            );

            $stock->increment('quantity', $quantity);
            $stock->refresh();

            // bump cache version so cached inventory queries are invalidated
            $this->bumpVersion($warehouseId);

            if ($stock->quantity < config('inventory.low_stock_threshold', 5)) {
                event(new LowStockDeducted($stock));
            }

            return $stock;
        });
    }
    /**
     * Decrease quantity (throws if not enough stock)
     */
    public function decrease(int $warehouseId, int $inventoryItemId, int $quantity): Stock
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Quantity must be positive');
        }

        return DB::transaction(function () use ($warehouseId, $inventoryItemId, $quantity) {
            $stock = Stock::where('warehouse_id', $warehouseId)
                ->where('inventory_item_id', $inventoryItemId)
                ->lockForUpdate()
                ->firstOrFail();


            $stock->decrement('quantity', $quantity);
            $stock->refresh();

            $this->bumpVersion($warehouseId);

            if ($stock->quantity < config('inventory.low_stock_threshold', 5)) {
                event(new LowStockDeducted($stock));
            }

            return $stock;
        });
    }

    /**
     * Build the cache key for a warehouse inventory query
     */
    public function cacheKeyForWarehouseInventory(int $warehouseId, array $filters = [], int $page = 1, int $perPage = null): string
    {
        $version = $this->getVersion($warehouseId);
        $perPage = $perPage ?? config('inventory.per_page', 10);

        // sort filters for deterministic key
        ksort($filters);
        return 'warehouse:'.$warehouseId.':inventory:v:'.$version.':p:'.$page.':pp:'.$perPage.':f:'.md5(json_encode($filters));
    }
}
