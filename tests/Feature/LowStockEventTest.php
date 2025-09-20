<?php

namespace Tests\Feature;

use App\Mail\LowStockAlert;
use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\Warehouse;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LowStockEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_low_stock_triggers_email_to_admin()
    {
        Mail::fake();

        $warehouse = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create();

        // create initial stock 10 -> decrease by 7 to get 3 which is below default threshold 5
        Stock::create(["warehouse_id" => $warehouse->id, "inventory_item_id" => $item->id, "quantity" => 10]);

        $service = $this->app->make(StockService::class);

        // perform decrease to trigger event + listener
        $service->decrease($warehouse->id, $item->id, 7);

        Mail::assertSent(LowStockAlert::class, function ($mail) use ($warehouse) {
            return $mail->hasTo(config('inventory.admin_email'));
        });
    }
}
