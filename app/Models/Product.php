<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'full_description',
        'price',
        'discount_price',
        'sku',
        'stock_quantity',
        'brand',
        'main_image',
        'gallery_images',
        'tags',
        'status',
        'is_featured',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'status' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cj()
    {
        return $this->hasOne(\App\Models\CjProduct::class, 'product_id');
    }

    // Resolve image URL — works for both CJ (full URL) and local uploads
    public function getImageUrlAttribute(): string
    {
        if (!$this->main_image) return 'https://placehold.co/600x700/f5f5f5/999?text=No+Image';
        if (str_starts_with($this->main_image, 'http')) return $this->main_image;
        return asset('assets/images/products/' . $this->main_image);
    }
}
