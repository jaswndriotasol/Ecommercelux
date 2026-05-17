@php
    // Resolve image URL — CJ products have full URLs, local products have filenames
    function resolveImg($img) {
        if (!$img) return null;
        if (str_starts_with($img, 'http')) return $img;
        return asset('assets/images/products/' . $img);
    }

    $mainImgUrl = resolveImg($product->main_image);

    // Build gallery: gallery_images array + ProductImage relation
    $galleryUrls = [];
    if (!empty($product->gallery_images)) {
        foreach ($product->gallery_images as $img) {
            $url = resolveImg($img);
            if ($url) $galleryUrls[] = $url;
        }
    }
    // Also add from images relation (local uploads)
    foreach ($product->images ?? [] as $img) {
        $url = resolveImg($img->image_path ?? null);
        if ($url && !in_array($url, $galleryUrls)) $galleryUrls[] = $url;
    }
    // Add main image as first thumb if not already there
    if ($mainImgUrl && !in_array($mainImgUrl, $galleryUrls)) {
        array_unshift($galleryUrls, $mainImgUrl);
    }
@endphp

<div class="product-gallery">

    {{-- Zoom Badge --}}
    <div class="pg-main-wrap" id="pgMainWrap">
        <img id="pgMainImg"
             src="{{ $mainImgUrl ?? 'https://placehold.co/600x700/f5f5f5/999?text=No+Image' }}"
             alt="{{ $product->name }}"
             class="pg-main-img"
             onerror="this.src='https://placehold.co/600x700/f5f5f5/999?text=No+Image'">
        <span class="pg-zoom-hint"><i class="fas fa-search-plus"></i></span>
    </div>

    {{-- Thumbnails --}}
    @if(count($galleryUrls) > 1)
    <div class="pg-thumbs">
        @foreach($galleryUrls as $i => $url)
        <div class="pg-thumb {{ $i === 0 ? 'active' : '' }}" onclick="pgSwitch(this, '{{ $url }}')">
            <img src="{{ $url }}"
                 alt="Image {{ $i + 1 }}"
                 loading="lazy"
                 onerror="this.parentElement.style.display='none'">
        </div>
        @endforeach
    </div>
    @endif

</div>

<style>
.product-gallery { display: flex; flex-direction: column; gap: 12px; position: sticky; top: 100px; }
.pg-main-wrap { position: relative; overflow: hidden; background: #f8f8f8; border-radius: 4px; aspect-ratio: 3/4; }
.pg-main-img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.5s ease; cursor: zoom-in; }
.pg-main-wrap:hover .pg-main-img { transform: scale(1.04); }
.pg-zoom-hint { position: absolute; bottom: 12px; right: 12px; background: rgba(0,0,0,0.5); color: #fff; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; opacity: 0; transition: opacity 0.3s; pointer-events: none; }
.pg-main-wrap:hover .pg-zoom-hint { opacity: 1; }
.pg-thumbs { display: flex; gap: 8px; flex-wrap: wrap; }
.pg-thumb { width: calc(25% - 6px); aspect-ratio: 1/1; overflow: hidden; border-radius: 4px; border: 2px solid transparent; cursor: pointer; background: #f5f5f5; transition: border-color 0.2s; flex-shrink: 0; }
.pg-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
.pg-thumb.active { border-color: #e71318; }
.pg-thumb:hover { border-color: #ccc; }
@media(max-width:768px) { .product-gallery { position: static; } .pg-thumb { width: calc(20% - 7px); } }
</style>

<script>
function pgSwitch(thumb, src) {
    document.getElementById('pgMainImg').src = src;
    document.querySelectorAll('.pg-thumb').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}
</script>
