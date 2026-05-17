<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CjProduct extends Model
{
    protected $fillable = [
        'cj_pid', 'product_id', 'category_id', 'name', 'slug', 'description',
        'main_image', 'images', 'cj_price', 'sell_price', 'sku', 'stock',
        'category_name', 'shipping_info', 'is_published', 'is_active', 'last_synced_at',
    ];

    protected $casts = [
        'images'        => 'array',
        'shipping_info' => 'array',
        'is_published'  => 'boolean',
        'is_active'     => 'boolean',
        'last_synced_at'=> 'datetime',
        'cj_price'      => 'decimal:2',
        'sell_price'    => 'decimal:2',
    ];

    public function variants(): HasMany
    {
        return $this->hasMany(CjVariant::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Profit margin in INR */
    public function getProfitAttribute(): float
    {
        $costInr = $this->cj_price * config('cj.currency.usd_to_inr');
        return round($this->sell_price - $costInr, 2);
    }
}
