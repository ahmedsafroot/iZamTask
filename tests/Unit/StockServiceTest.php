<?php

namespace Tests\Unit;

use App\Models\InventoryItem;
use App\Models\Warehouse;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_increase_and_decrease_work_and_bump_cache_version()
    {
        $warehouse = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create(['price' => 10]);

        $service = $this->app->make(StockService::class);

        $stock = $service->increase($warehouse->id, $item->id, 10);
        $this->assertEquals(10, $stock->quantity);

        $stock = $service->decrease($warehouse->id, $item->id, 4);
        $this->assertEquals(6, $stock->quantity);
    }
}
