@php
    $raw    = $product['productImage'] ?? '';
    $imgUrl = str_starts_with(trim($raw), '[') ? (json_decode($raw, true)[0] ?? '') : $raw;
    $cost   = (float)($product['sellPrice'] ?? $product['productPrice'] ?? 0);
    $sell   = app(\App\Services\CjPricingService::class)->calculateSellPrice($cost);
    $done   = $product['already_imported'] ?? false;
@endphp
<div class="p-3 hover:bg-gray-50 transition-all relative group card-item">

    @if(!$done)
    <input type="checkbox" name="pids[]" value="{{ $product['pid'] }}"
        class="product-checkbox absolute top-3 left-3 w-4 h-4 rounded accent-red-500 z-10 cursor-pointer">
    @else
    <input type="checkbox" disabled class="product-checkbox absolute top-3 left-3 w-4 h-4 rounded z-10 opacity-30">
    @endif

    @if($done)
    <span class="absolute top-2 right-2 px-2 py-0.5 bg-green-50 text-green-600 text-[9px] font-bold rounded-full z-10">✓ Imported</span>
    @endif

    <div class="relative overflow-hidden rounded-xl mb-2 bg-gray-100" style="aspect-ratio:1/1">
        <img src="{{ $imgUrl }}" alt="{{ $product['productNameEn'] ?? '' }}"
             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
             onerror="this.src='https://placehold.co/200x200/f5f5f5/ccc?text=No+Image'">
    </div>

    <p class="text-xs font-bold text-gray-900 line-clamp-2 mb-1 leading-tight">{{ Str::limit($product['productNameEn'] ?? $product['productName'] ?? 'N/A', 55) }}</p>
    <p class="text-[10px] text-gray-400 mb-2 truncate">{{ $product['categoryName'] ?? '' }}</p>

    <div class="flex items-center justify-between mb-2">
        <span class="text-[10px] text-gray-400">Cost: <strong class="text-gray-700">${{ $cost }}</strong></span>
        <span class="text-xs font-black" style="color:#e8353b">₹{{ number_format($sell) }}</span>
    </div>

    @if(!$done)
    <form action="{{ route('admin.cj.products.import') }}" method="POST">
        @csrf
        <input type="hidden" name="pid" value="{{ $product['pid'] }}">
        <select name="category_id" class="w-full text-[10px] border border-gray-200 rounded-lg px-2 py-1 mb-1.5 focus:outline-none bg-gray-50">
            <option value="">-- Category --</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ ($activeCategory && $cat->slug===$activeCategory) ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
            @endforeach
        </select>
        <button type="submit" class="w-full py-1.5 rounded-lg text-[10px] font-bold text-white hover:opacity-90 transition-all" style="background:#e8353b">
            <i class="fas fa-download mr-1"></i> Import
        </button>
    </form>
    @else
    <div class="w-full py-1.5 rounded-lg text-[10px] font-bold text-center bg-green-50 text-green-600">
        <i class="fas fa-check mr-1"></i> Already Imported
    </div>
    @endif
</div>
