@php
    $imgUrl = str_starts_with($product->main_image ?? '', 'http')
        ? $product->main_image
        : asset('assets/images/products/' . $product->main_image);

    $sellPrice = $product->discount_price ?? $product->price;
    $oldPrice  = $product->discount_price ? $product->price : null;

    // Get variants from CJ if available
    $cjProduct = $product->cj ?? null;
    $variants  = optional($cjProduct)->variants ?? collect();
    $sizes     = $variants->whereNotNull('size')->where('size','!=','')->pluck('size')->unique()->sort()->values();
    $colors    = $variants->whereNotNull('color')->where('color','!=','')->pluck('color')->unique()->values();
    // Group variants by size for stock check
    $sizeStock = $variants->whereNotNull('size')->groupBy('size')->map(fn($v)=>$v->sum('stock'));
    $categoryName = strtolower($product->category->name ?? '');
    $isJewelry = str_contains($categoryName, 'jewel') || str_contains($categoryName, 'ring') || str_contains($categoryName, 'necklace');
    $showSizes = $sizes->count() && !$isJewelry;
@endphp

<div class="product-info">
    <script>
        window.currentProduct = {
            id:       {{ $product->id }},
            name:     "{{ addslashes($product->name) }}",
            image:    "{{ $imgUrl }}",
            price:    {{ $sellPrice }},
            oldPrice: {{ $oldPrice ?? 'null' }}
        };
    </script>

    {{-- Breadcrumb --}}
    <p class="pi-subtitle">
        <a href="{{ route('shop') }}" style="color:inherit;text-decoration:none">Shop</a>
        / {{ $product->category->name ?? 'Collection' }}
    </p>

    <h1 class="pi-title">{{ $product->name }}</h1>

    {{-- Price --}}
    <div class="pi-price">
        @if($oldPrice)
            <span class="pi-price-old">₹{{ number_format($oldPrice) }}</span>
            <span class="pi-price-new">₹{{ number_format($sellPrice) }}</span>
            <span class="pi-discount-badge">{{ round((($oldPrice - $sellPrice) / $oldPrice) * 100) }}% OFF</span>
        @else
            <span class="pi-price-new">₹{{ number_format($sellPrice) }}</span>
        @endif
    </div>

    {{-- Stock --}}
    <div class="pi-stock">
        @if($product->stock_quantity > 0)
            <span class="pi-in-stock"><i class="fas fa-check-circle"></i> In Stock</span>
        @else
            <span class="pi-out-stock"><i class="fas fa-times-circle"></i> Out of Stock</span>
        @endif
    </div>

    {{-- Color Selector (from CJ variants) --}}
    @if($colors->count())
    <div class="pi-option-group">
        <span class="pi-label">Color: <strong id="selectedColor">{{ $colors->first() }}</strong></span>
        <div class="pi-color-grid">
            @foreach($colors as $color)
            <button class="pi-color-btn {{ $loop->first ? 'active' : '' }}"
                    data-color="{{ $color }}"
                    onclick="selectColor(this)"
                    title="{{ $color }}">{{ $color }}</button>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Size Selector --}}
    @if($showSizes)
    <div class="pi-shoe-size">
        <div class="pi-size-header">
            <span class="pi-label">Size: <strong id="selectedSize">—</strong></span>
        </div>
        <div class="pi-shoe-size-grid">
            @foreach($sizes as $size)
            @php $inStock = ($sizeStock[$size] ?? 0) > 0; @endphp
            <button class="pi-shoe-btn {{ !$inStock ? 'pi-size-oos' : '' }}"
                    data-size="{{ $size }}"
                    type="button"
                    {{ !$inStock ? 'disabled' : '' }}
                    onclick="selectSize(this)">{{ $size }}</button>
            @endforeach
        </div>
        <p id="sizeError" style="display:none;color:#e8353b;font-size:12px;margin-top:8px;">
            <i class="fas fa-exclamation-circle"></i> Please select a size first
        </p>
    </div>
    @endif

    {{-- Quantity + Cart --}}
    <div class="pi-actions">
        <div class="pi-qty">
            <button class="pi-qty-btn minus" type="button">−</button>
            <input type="number" value="1" min="1" max="{{ $product->stock_quantity }}" class="pi-qty-input" id="piQtyInput">
            <button class="pi-qty-btn plus" type="button">+</button>
        </div>
        <button class="pi-add-to-cart {{ $product->stock_quantity <= 0 ? 'pi-disabled' : '' }}"
                {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
            {{ $product->stock_quantity <= 0 ? 'OUT OF STOCK' : 'ADD TO CART' }}
        </button>
        <button class="pi-wishlist-btn wl-toggle-btn" type="button"
            data-id="{{ $product->id }}"
            data-name="{{ $product->name }}"
            data-price="₹{{ number_format($sellPrice) }}"
            data-image="{{ $imgUrl }}"
            data-url="{{ route('products.show', $product->slug) }}"
            data-category="{{ $product->category->name ?? '' }}"
            title="Wishlist">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
        </button>
    </div>

    {{-- Buy Now --}}
    @if($product->stock_quantity > 0)
    <div class="pi-buy-now-wrap">
        <button class="pi-buy-now" type="button">
            <i class="fas fa-bolt"></i> BUY NOW
        </button>
    </div>
    @endif

    {{-- Trust Badges --}}
    <div class="pi-trust">
        <div class="pi-trust-item"><i class="fas fa-truck"></i><span>Free Delivery</span></div>
        <div class="pi-trust-item"><i class="fas fa-undo"></i><span>Easy Returns</span></div>
        <div class="pi-trust-item"><i class="fas fa-shield-alt"></i><span>Secure Payment</span></div>
    </div>

    {{-- Accordion --}}
    <div class="pi-accordion">
        <div class="pi-acc-item active">
            <button class="pi-acc-btn" type="button">
                Product Description <i class="fas fa-chevron-down pi-acc-icon"></i>
            </button>
            <div class="pi-acc-content">
                @if($product->short_description)
                    <p>{{ $product->short_description }}</p>
                @endif
                @if($product->full_description)
                    <div style="margin-top:10px;font-size:13px;line-height:1.8;color:#555">
                        {!! strip_tags($product->full_description, '<p><br><b><strong><ul><li>') !!}
                    </div>
                @endif
            </div>
        </div>
        <div class="pi-acc-item">
            <button class="pi-acc-btn" type="button">
                Specifications <i class="fas fa-chevron-down pi-acc-icon"></i>
            </button>
            <div class="pi-acc-content">
                <ul style="padding-left:0;list-style:none;font-size:13px">
                    <li style="padding:7px 0;border-bottom:1px solid #f5f5f5"><strong>SKU:</strong> {{ $product->sku }}</li>
                    <li style="padding:7px 0;border-bottom:1px solid #f5f5f5"><strong>Category:</strong> {{ $product->category->name ?? 'N/A' }}</li>
                    @if($showSizes)<li style="padding:7px 0;border-bottom:1px solid #f5f5f5"><strong>Available Sizes:</strong> {{ $sizes->implode(', ') }}</li>@endif
                    @if($colors->count())<li style="padding:7px 0;border-bottom:1px solid #f5f5f5"><strong>Colors:</strong> {{ $colors->implode(', ') }}</li>@endif
                    <li style="padding:7px 0"><strong>Stock:</strong> {{ $product->stock_quantity }} units</li>
                </ul>
            </div>
        </div>
        <div class="pi-acc-item">
            <button class="pi-acc-btn" type="button">
                Return &amp; Refund Policy <i class="fas fa-chevron-down pi-acc-icon"></i>
            </button>
            <div class="pi-acc-content">
                <ul style="padding-left:0;list-style:none;font-size:13px;line-height:1.9">
                    <li style="padding:6px 0;border-bottom:1px solid #f5f5f5">
                        <i class="fas fa-check-circle" style="color:#16a34a;margin-right:6px"></i>
                        <strong>15-Day Return Window</strong> — Returns accepted within 15 days of delivery for quality issues.
                    </li>
                    <li style="padding:6px 0;border-bottom:1px solid #f5f5f5">
                        <i class="fas fa-check-circle" style="color:#16a34a;margin-right:6px"></i>
                        <strong>Eligible Reasons</strong> — Wrong item, damaged/defective product, item not as described.
                    </li>
                    <li style="padding:6px 0;border-bottom:1px solid #f5f5f5">
                        <i class="fas fa-times-circle" style="color:#dc2626;margin-right:6px"></i>
                        <strong>Not Eligible</strong> — Change of mind, wrong size ordered, used/washed items.
                    </li>
                    <li style="padding:6px 0;border-bottom:1px solid #f5f5f5">
                        <i class="fas fa-info-circle" style="color:#2563eb;margin-right:6px"></i>
                        <strong>Refund Process</strong> — Refund issued within 5–7 business days after return is received and inspected.
                    </li>
                    <li style="padding:6px 0">
                        <i class="fas fa-envelope" style="color:#e71318;margin-right:6px"></i>
                        To initiate a return, contact us at <strong>support@luxestore.com</strong> with your order number and photos.
                    </li>
                </ul>
            </div>
        </div>
    </div>

</div>

<style>
.pi-discount-badge { background:#e71318; color:#fff; font-size:10px; font-weight:800; padding:3px 8px; border-radius:2px; margin-left:8px; vertical-align: middle; }
.pi-trust { display:flex; gap:16px; margin:18px 0; padding:14px 0; border-top:1px solid #f0f0f0; border-bottom:1px solid #f0f0f0; }
.pi-trust-item { display:flex; align-items:center; gap:6px; font-size:11px; font-weight:600; color:#555; }
.pi-trust-item i { color:#e71318; font-size:14px; }
.pi-option-group { margin-bottom:16px; }
.pi-color-grid { display:flex; flex-wrap:wrap; gap:8px; margin-top:8px; }
.pi-color-btn { padding:5px 14px; border:1.5px solid #ddd; background:#fff; font-size:11px; font-weight:600; cursor:pointer; border-radius:2px; transition:all 0.2s; }
.pi-color-btn.active, .pi-color-btn:hover { border-color:#e71318; color:#e71318; }
.pi-acc-icon { font-size:10px; margin-left:auto; transition:transform 0.3s; }
.pi-acc-item.active .pi-acc-icon { transform:rotate(180deg); }
.pi-size-oos { opacity:0.35; cursor:not-allowed; text-decoration:line-through; }
</style>

<script>
function selectSize(btn) {
    document.querySelectorAll('.pi-shoe-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('selectedSize').textContent = btn.dataset.size;
    document.getElementById('sizeError').style.display = 'none';
}
function selectColor(btn) {
    document.querySelectorAll('.pi-color-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('selectedColor').textContent = btn.dataset.color;
}
</script>
