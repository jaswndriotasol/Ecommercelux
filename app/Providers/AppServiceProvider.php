<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\OrderPlaced;
use App\Listeners\SubmitOrderToCjListener;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Auto-submit order to CJ when order is placed
        Event::listen(OrderPlaced::class, SubmitOrderToCjListener::class);
    }
}
