@php
    $imgUrl = str_starts_with($product->main_image ?? '', 'http')
        ? $product->main_image
        : asset('assets/images/products/' . ($product->main_image ?? '1.jpg'));

    // If this product is linked to a CJ product, prefer CJ sell price and show variants
    $cj = $product->cj ?? null;
    $cjPrice = $cj->sell_price ?? null;
    $variants = collect(optional($cj)->variants ?? []);
    $sizes = $variants->pluck('size')->filter()->unique()->values();
    $colors = $variants->pluck('color')->filter()->unique()->values();

    $sellPrice = $product->discount_price ?? ($cjPrice ?? $product->price);
@endphp

<a href="{{ route('products.show', $product->slug) }}" class="product-card-premium reveal">

    {{-- Image --}}
    <div class="pcp-img-wrap">
        <img src="{{ $imgUrl }}"
             alt="{{ $product->name }}"
             class="pcp-img"
             loading="lazy"
             onerror="this.src='https://placehold.co/400x500/f5f5f5/999?text=No+Image'">

        {{-- Badges --}}
        @if($product->discount_price)
            <span class="pcp-badge pcp-badge-sale">
                {{ round((($product->price - $product->discount_price) / $product->price) * 100) }}% OFF
            </span>
        @elseif($product->is_featured)
            <span class="pcp-badge pcp-badge-featured">Featured</span>
        @endif

        {{-- Overlay CTA --}}
        <div class="pcp-overlay">
            <span class="pcp-cta">View Product</span>
        </div>

        {{-- Wishlist --}}
        <button class="wl-toggle-btn pcp-wishlist"
            data-id="{{ $product->id }}"
            data-name="{{ $product->name }}"
            data-price="₹{{ number_format($sellPrice) }}"
            data-image="{{ $imgUrl }}"
            data-url="{{ route('products.show', $product->slug) }}"
            data-category="{{ $product->category->name ?? '' }}"
            title="Add to Wishlist">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        </button>
    </div>

    {{-- Info --}}
    <div class="pcp-body">
        <p class="pcp-category">{{ $product->category->name ?? 'Collection' }}</p>
        <h3 class="pcp-name">{{ Str::limit($product->name, 45) }}</h3>
        <div class="pcp-price">
            @if($product->discount_price)
                <span class="pcp-old">₹{{ number_format($product->price) }}</span>
                <span class="pcp-new">₹{{ number_format($product->discount_price) }}</span>
            @else
                @if($cjPrice)
                    <span class="pcp-new">₹{{ number_format($cjPrice) }}</span>
                    <small style="color:#888;margin-left:6px;font-weight:600;font-size:11px">via CJ</small>
                @else
                    <span class="pcp-new">₹{{ number_format($product->price) }}</span>
                @endif
            @endif
        </div>

        @if($sizes->count())
        <div class="pcp-variants" style="margin-top:8px">
            @foreach($sizes->slice(0,5) as $s)
                <span class="pcp-variant">{{ $s }}</span>
            @endforeach
            @if($sizes->count() > 5)
                <span class="pcp-variant">+{{ $sizes->count() - 5 }}</span>
            @endif
        </div>
        @endif
    </div>

</a>
