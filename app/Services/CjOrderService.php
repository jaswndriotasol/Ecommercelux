<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CjOrder;
use App\Models\CjVariant;
use App\Models\CjSyncLog;
use Illuminate\Support\Facades\Log;

class CjOrderService
{
    public function __construct(private CjApiService $api) {}

    /**
     * Submit a local order to CJ Dropshipping
     */
    public function submitOrder(Order $order): CjOrder
    {
        // Prevent duplicate submission
        if ($existing = CjOrder::where('order_id', $order->id)->whereNotNull('cj_order_id')->first()) {
            return $existing;
        }

        $address = is_array($order->shipping_address)
            ? $order->shipping_address
            : json_decode($order->shipping_address, true);

        $products = $this->buildOrderProducts($order);

        if (empty($products)) {
            throw new \RuntimeException("Order #{$order->order_number} has no CJ products to submit.");
        }

        $payload = [
            'orderNumber'    => $order->order_number,
            'shippingZip'    => $address['zip'] ?? $address['pincode'] ?? '',
            'shippingCountry'=> $address['country'] ?? 'IN',
            'shippingCountryCode' => 'IN',
            'shippingProvince'    => $address['state'] ?? '',
            'shippingCity'        => $address['city'] ?? '',
            'shippingAddress'     => $address['address'] ?? $address['street'] ?? '',
            'shippingCustomerName'=> $order->customer_name,
            'shippingPhone'       => $order->customer_phone,
            'remark'              => "Order #{$order->order_number}",
            'products'            => $products,
        ];

        $response = $this->api->createOrder($payload);

        $cjOrder = CjOrder::updateOrCreate(
            ['order_id' => $order->id],
            [
                'cj_order_id'  => $response['data']['orderId'] ?? null,
                'status'       => ($response['result'] ?? false) ? 'submitted' : 'pending',
                'cj_response'  => $response,
                'submitted_at' => ($response['result'] ?? false) ? now() : null,
            ]
        );

        $logStatus = ($response['result'] ?? false) ? 'success' : 'failed';
        CjSyncLog::record('order_submit', $logStatus, $order->order_number, $response['message'] ?? null, $payload);

        return $cjOrder;
    }

    /**
     * Sync status of all pending/submitted CJ orders
     */
    public function syncOrderStatuses(): void
    {
        $orders = CjOrder::whereNotNull('cj_order_id')
            ->whereNotIn('status', ['delivered', 'canceled'])
            ->get();

        foreach ($orders as $cjOrder) {
            try {
                $response = $this->api->getOrderDetail($cjOrder->cj_order_id);

                if (! ($response['result'] ?? false)) continue;

                $data   = $response['data'] ?? [];
                $status = $this->mapCjStatus($data['orderStatus'] ?? '');

                $updates = ['status' => $status, 'cj_response' => $response];

                if ($status === 'shipped' && ! $cjOrder->shipped_at) {
                    $updates['shipped_at'] = now();
                    // Get tracking
                    $tracking = $this->api->getTracking($cjOrder->cj_order_id);
                    if ($tracking['result'] ?? false) {
                        $t = $tracking['data'][0] ?? [];
                        $updates['tracking_number'] = $t['trackNumber'] ?? null;
                        $updates['tracking_url']    = $t['trackUrl'] ?? null;
                        $updates['carrier']         = $t['logisticName'] ?? null;
                    }
                }

                if ($status === 'delivered' && ! $cjOrder->delivered_at) {
                    $updates['delivered_at'] = now();
                }

                $cjOrder->update($updates);

                // Sync to main order status
                $this->syncToMainOrder($cjOrder->order_id, $status);

                CjSyncLog::record('order_sync', 'success', $cjOrder->cj_order_id, "Status: {$status}");

            } catch (\Exception $e) {
                Log::error("CJ order sync failed: {$cjOrder->cj_order_id}", ['error' => $e->getMessage()]);
                CjSyncLog::record('order_sync', 'failed', $cjOrder->cj_order_id, $e->getMessage());
            }
        }
    }

    private function buildOrderProducts(Order $order): array
    {
        $products = [];

        foreach ($order->items as $item) {
            // Find CJ variant by SKU or product
            $variant = CjVariant::where('sku', $item->sku ?? '')
                ->orWhereHas('cjProduct', fn($q) => $q->where('product_id', $item->product_id))
                ->first();

            if (! $variant) continue;

            $products[] = [
                'vid'      => $variant->cj_vid,
                'quantity' => $item->quantity,
            ];
        }

        return $products;
    }

    private function mapCjStatus(string $cjStatus): string
    {
        return match (strtoupper($cjStatus)) {
            'CREATED', 'SUBMITTED'  => 'submitted',
            'PROCESSING', 'PAYING'  => 'processing',
            'SHIPPED', 'IN_TRANSIT' => 'shipped',
            'DELIVERED', 'SUCCESS'  => 'delivered',
            'CANCELLED', 'CANCELED' => 'canceled',
            default                 => 'processing',
        };
    }

    private function syncToMainOrder(int $orderId, string $status): void
    {
        $map = [
            'submitted'  => 'processing',
            'processing' => 'processing',
            'shipped'    => 'shipped',
            'delivered'  => 'delivered',
            'canceled'   => 'cancelled',
        ];

        if (isset($map[$status])) {
            \App\Models\Order::where('id', $orderId)->update(['order_status' => $map[$status]]);
        }
    }
}
