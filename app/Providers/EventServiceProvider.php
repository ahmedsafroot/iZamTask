<?php

namespace App\Providers;

use App\Events\LowStockDeducted;
use App\Listeners\SendLowStockEmail;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        LowStockDeducted::class => [
            SendLowStockEmail::class,
        ],
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
