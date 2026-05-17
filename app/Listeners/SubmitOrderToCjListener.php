<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Jobs\SubmitOrderToCj;

class SubmitOrderToCjListener
{
    public function handle(OrderPlaced $event): void
    {
        // Delay 10 seconds to let payment confirm first
        SubmitOrderToCj::dispatch($event->order->id)->delay(now()->addSeconds(10));
    }
}
