<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CjOrder extends Model
{
    protected $fillable = [
        'order_id', 'cj_order_id', 'status', 'tracking_number',
        'tracking_url', 'carrier', 'cj_response', 'submitted_at',
        'shipped_at', 'delivered_at',
    ];

    protected $casts = [
        'cj_response'  => 'array',
        'submitted_at' => 'datetime',
        'shipped_at'   => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'submitted'  => 'bg-blue-100 text-blue-700',
            'processing' => 'bg-yellow-100 text-yellow-700',
            'shipped'    => 'bg-purple-100 text-purple-700',
            'delivered'  => 'bg-green-100 text-green-700',
            'canceled'   => 'bg-red-100 text-red-700',
            default      => 'bg-gray-100 text-gray-700',
        };
    }
}
