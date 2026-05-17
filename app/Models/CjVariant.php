<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CjVariant extends Model
{
    protected $fillable = [
        'cj_product_id', 'cj_vid', 'sku', 'name', 'size', 'color',
        'image', 'cj_price', 'sell_price', 'stock', 'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'cj_price'   => 'decimal:2',
        'sell_price' => 'decimal:2',
    ];

    public function cjProduct(): BelongsTo
    {
        return $this->belongsTo(CjProduct::class);
    }
}
