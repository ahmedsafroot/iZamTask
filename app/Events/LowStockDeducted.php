<?php

namespace App\Events;

use App\Models\Stock;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LowStockDeducted
{
    use Dispatchable, SerializesModels;

    public Stock $stock;

    public function __construct(Stock $stock)
    {
        $this->stock = $stock;
    }
}
