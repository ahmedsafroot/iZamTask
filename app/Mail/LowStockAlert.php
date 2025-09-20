<?php

namespace App\Mail;

use App\Models\Stock;
use Illuminate\Mail\Mailable;

class LowStockAlert extends Mailable
{
    public Stock $stock;

    public function __construct(Stock $stock)
    {
        $this->stock = $stock;
    }

    public function build()
    {
        return $this->subject('Low stock alert: ' . $this->stock->inventoryItem->name)
            ->view('emails.low_stock_alert')
            ->with(['stock' => $this->stock, 'threshold' => config('inventory.low_stock_threshold')]);
    }
}
