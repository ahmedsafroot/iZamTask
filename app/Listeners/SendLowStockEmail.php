<?php

namespace App\Listeners;

use App\Events\LowStockDeducted;
use App\Mail\LowStockAlert;
use Illuminate\Support\Facades\Mail;

class SendLowStockEmail
{
    public function handle(LowStockDeducted $event)
    {
        $admin = config('inventory.admin_email');
        if (!$admin) {
            return;
        }

        Mail::to($admin)->send(new LowStockAlert($event->stock));
    }
}
