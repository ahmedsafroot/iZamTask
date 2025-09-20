<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StockTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_transfer_adjusts_stock_and_creates_transfer_record()
    {
        $from = Warehouse::factory()->create();
        $to = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create();

        // make initial stock in 'from'
        Stock::create(["warehouse_id" => $from->id, "inventory_item_id" => $item->id, "quantity" => 10]);

        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);

        $payload = [
            'from_warehouse_id' => $from->id,
            'to_warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 3,
        ];

        $this->postJson('/api/stock-transfers', $payload)
            ->assertStatus(200)
            ->assertJson(['message' => 'Transfer completed successfully']);

        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $from->id,
            'inventory_item_id' => $item->id,
            'quantity' => 7,
        ]);

        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 3,
        ]);

        $this->assertDatabaseHas('stock_transfers', [
            'from_warehouse_id' => $from->id,
            'to_warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 3,
            'user_id' => $user->id,
        ]);
    }
}
