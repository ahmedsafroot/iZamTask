<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;
use App\Models\InventoryItem;
use App\Models\Stock;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = Warehouse::factory()->count(2)->create();

        $items = InventoryItem::factory()->count(100)->create();

        foreach ($warehouses as $warehouse) {
            foreach ($items as $item) {
                Stock::updateOrCreate(
                    [
                        'warehouse_id' => $warehouse->id,
                        'inventory_item_id' => $item->id,
                    ],
                    [
                        'quantity' => rand(0, 100),
                    ]
                );
            }
        }
    }
}
