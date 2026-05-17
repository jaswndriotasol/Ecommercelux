<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderTracking;
use App\Models\CjOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrackingController extends Controller
{
    /** Public tracking page — search by order number */
    public function index(Request $request)
    {
        $tracking = null;
        $order    = null;
        $error    = null;

        if ($request->filled('order_number')) {
            $order = Order::with(['tracking', 'cjOrder', 'items'])
                ->where('order_number', $request->order_number)
                ->first();

            if (!$order) {
                $error = 'Order not found. Please check your order number.';
            } else {
                $tracking = $order->tracking;

                // If no local tracking, check CJ order for tracking info
                if (!$tracking && $order->cjOrder?->tracking_number) {
                    $cj = $order->cjOrder;
                    $tracking = OrderTracking::updateOrCreate(
                        ['order_id' => $order->id],
                        [
                            'tracking_number' => $cj->tracking_number,
                            'carrier'         => $cj->carrier,
                            'tracking_url'    => $cj->tracking_url,
                            'status'          => $this->mapCjStatus($cj->status),
                            'timeline'        => $this->buildTimeline($cj),
                        ]
                    );
                }

                // Auto-create tracking record if order exists but no tracking
                if (!$tracking) {
                    $tracking = OrderTracking::firstOrCreate(
                        ['order_id' => $order->id],
                        [
                            'status'   => $this->mapOrderStatus($order->order_status),
                            'timeline' => $this->buildDefaultTimeline($order),
                        ]
                    );
                }
            }
        }

        return view('frontend.tracking', compact('order', 'tracking', 'error'));
    }

    /** Customer account — my orders tracking */
    public function myOrder(int $orderId)
    {
        $customer = Auth::guard('customer')->user();

        $order = Order::with(['tracking', 'cjOrder', 'items.product'])
            ->where('id', $orderId)
            ->where('customer_id', $customer->id)
            ->firstOrFail();

        $tracking = $order->tracking;

        if (!$tracking && $order->cjOrder?->tracking_number) {
            $cj = $order->cjOrder;
            $tracking = OrderTracking::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'tracking_number' => $cj->tracking_number,
                    'carrier'         => $cj->carrier,
                    'tracking_url'    => $cj->tracking_url,
                    'status'          => $this->mapCjStatus($cj->status),
                    'timeline'        => $this->buildTimeline($cj),
                ]
            );
        }

        if (!$tracking) {
            $tracking = OrderTracking::firstOrCreate(
                ['order_id' => $order->id],
                [
                    'status'   => $this->mapOrderStatus($order->order_status),
                    'timeline' => $this->buildDefaultTimeline($order),
                ]
            );
        }

        return view('frontend.tracking', compact('order', 'tracking', 'error'));
    }

    private function mapCjStatus(string $status): string
    {
        return match ($status) {
            'submitted', 'processing' => 'processing',
            'shipped'                 => 'shipped',
            'delivered'               => 'delivered',
            'canceled'                => 'canceled',
            default                   => 'pending',
        };
    }

    private function mapOrderStatus(string $status): string
    {
        return match ($status) {
            'processing' => 'processing',
            'shipped'    => 'shipped',
            'delivered'  => 'delivered',
            'cancelled'  => 'canceled',
            default      => 'pending',
        };
    }

    private function buildTimeline(CjOrder $cj): array
    {
        $timeline = [
            ['status' => 'pending',    'label' => 'Order Placed',  'time' => $cj->created_at?->format('d M Y, h:i A'),  'done' => true],
            ['status' => 'processing', 'label' => 'Processing',    'time' => $cj->submitted_at?->format('d M Y, h:i A'), 'done' => (bool)$cj->submitted_at],
            ['status' => 'shipped',    'label' => 'Shipped',       'time' => $cj->shipped_at?->format('d M Y, h:i A'),   'done' => (bool)$cj->shipped_at],
            ['status' => 'delivered',  'label' => 'Delivered',     'time' => $cj->delivered_at?->format('d M Y, h:i A'), 'done' => (bool)$cj->delivered_at],
        ];
        return $timeline;
    }

    private function buildDefaultTimeline(Order $order): array
    {
        $step = match ($order->order_status) {
            'processing' => 2, 'shipped' => 3, 'delivered' => 4, default => 1,
        };
        return [
            ['status' => 'pending',    'label' => 'Order Placed', 'time' => $order->created_at->format('d M Y, h:i A'), 'done' => $step >= 1],
            ['status' => 'processing', 'label' => 'Processing',   'time' => null, 'done' => $step >= 2],
            ['status' => 'shipped',    'label' => 'Shipped',      'time' => null, 'done' => $step >= 3],
            ['status' => 'delivered',  'label' => 'Delivered',    'time' => null, 'done' => $step >= 4],
        ];
    }
}
