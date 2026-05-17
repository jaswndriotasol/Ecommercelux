<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderTracking extends Model
{
    protected $fillable = [
        'order_id', 'tracking_number', 'carrier', 'tracking_url',
        'status', 'timeline', 'estimated_delivery',
    ];

    protected $casts = [
        'timeline'           => 'array',
        'estimated_delivery' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'          => 'Order Placed',
            'processing'       => 'Processing',
            'shipped'          => 'Shipped',
            'out_for_delivery' => 'Out for Delivery',
            'delivered'        => 'Delivered',
            'canceled'         => 'Canceled',
            default            => ucfirst($this->status),
        };
    }

    public function getStatusStepAttribute(): int
    {
        return match ($this->status) {
            'pending'          => 1,
            'processing'       => 2,
            'shipped'          => 3,
            'out_for_delivery' => 4,
            'delivered'        => 5,
            default            => 1,
        };
    }
}
