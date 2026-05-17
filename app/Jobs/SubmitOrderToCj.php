<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\CjOrderService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SubmitOrderToCj implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;
    public int $backoff = 30;

    public function __construct(private int $orderId) {}

    public function handle(CjOrderService $service): void
    {
        $order = Order::with('items')->findOrFail($this->orderId);
        $service->submitOrder($order);
    }

    public function failed(\Throwable $e): void
    {
        \App\Models\CjSyncLog::record('order_submit', 'failed', (string) $this->orderId, $e->getMessage());
    }
}
