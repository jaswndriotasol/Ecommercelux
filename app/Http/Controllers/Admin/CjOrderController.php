<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CjOrder;
use App\Models\CjSyncLog;
use App\Models\Order;
use App\Jobs\SubmitOrderToCj;
use App\Jobs\SyncCjOrderStatuses;
use Illuminate\Http\Request;

class CjOrderController extends Controller
{
    /** CJ Orders list */
    public function index()
    {
        $cjOrders = CjOrder::with('order')
            ->latest()
            ->paginate(20);

        return view('admin.cj.orders.index', compact('cjOrders'));
    }

    /** Manually submit order to CJ */
    public function submit(int $orderId)
    {
        SubmitOrderToCj::dispatch($orderId);
        return back()->with('success', 'Order submission queued!');
    }

    /** Trigger order status sync */
    public function syncStatuses()
    {
        SyncCjOrderStatuses::dispatch();
        return back()->with('success', 'Order sync job queued!');
    }

    /** View sync logs */
    public function logs(Request $request)
    {
        $logs = CjSyncLog::query()
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(50);

        return view('admin.cj.logs', compact('logs'));
    }

    /** Show CJ order detail */
    public function show(CjOrder $cjOrder)
    {
        $cjOrder->load('order.items');
        return view('admin.cj.orders.show', compact('cjOrder'));
    }
}
