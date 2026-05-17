@extends('admin.layouts.admin')

@section('admin_content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">CJ Products — Search & Import</h1>
            <p class="text-sm text-gray-500">Click a category to load 100+ trending products instantly.</p>
        </div>
        <a href="{{ route('admin.cj.products.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Back</a>
    </div>

    {{-- Category Tabs --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-3">Browse by Category — click to load trending</p>
        <div class="flex flex-wrap gap-2">
            @php
            $tabIcons = ['women-sneakers'=>'fas fa-shoe-prints','men-sneakers'=>'fas fa-shoe-prints',
                'women-clothes'=>'fas fa-tshirt','men-clothes'=>'fas fa-tshirt',
                'women-shoes'=>'fas fa-socks','men-shoes'=>'fas fa-socks',
                'bags-wallets'=>'fas fa-shopping-bag','jewelry'=>'fas fa-gem',
                'sports-fitness'=>'fas fa-dumbbell','electronics'=>'fas fa-headphones',
                'home-living'=>'fas fa-home','beauty'=>'fas fa-spa'];
            $activeCategory = request('category','');
            @endphp
            @foreach($categories as $cat)
            <a href="{{ route('admin.cj.products.search') }}?category={{ $cat->slug }}"
               class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all border
                      {{ $activeCategory===$cat->slug ? 'text-white border-transparent shadow-md' : 'bg-gray-50 text-gray-600 border-gray-100 hover:bg-gray-100' }}"
               style="{{ $activeCategory===$cat->slug ? 'background:#e8353b' : '' }}">
                <i class="{{ $tabIcons[$cat->slug]??'fas fa-tag' }} text-[10px]"></i>{{ $cat->name }}
            </a>
            @endforeach
        </div>
    </div>

    {{-- Search Bar --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.cj.products.search') }}" class="flex gap-3">
            <div class="relative flex-1">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                <input type="text" name="keyword" id="searchInput" value="{{ request('keyword', $keyword ?? '') }}"
                    placeholder="Search any product (sneakers, dress, watch, bag)..."
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-red-300 transition-all">
            </div>
            <button type="submit" class="px-6 py-3 rounded-xl text-sm font-bold text-white hover:opacity-90 transition-all" style="background:#e8353b">
                <i class="fas fa-search mr-2"></i>Search
            </button>
        </form>
    </div>

    {{-- Stats bar --}}
    @if(isset($results) && !empty($results['products']))
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <span class="text-sm font-bold text-gray-700" id="productCount">
                Showing <span id="shownCount">{{ count($results['products']) }}</span> of {{ number_format($results['total']) }} products
            </span>
            @if($keyword)
            <span class="px-3 py-1 bg-red-50 text-red-600 text-xs font-bold rounded-full">{{ $keyword }}</span>
            @endif
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs text-gray-400">Auto-refresh trending every 30s</span>
            <div id="refreshDot" class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
        </div>
    </div>
    @endif

    {{-- Bulk Form --}}
    <form id="bulkForm" action="{{ route('admin.cj.products.bulk-import') }}" method="POST">
        @csrf
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            {{-- Toolbar --}}
            @if(isset($results) && !empty($results['products']))
            <div class="p-4 border-b border-gray-50 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sticky top-[70px] bg-white z-10 shadow-sm">
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="selectAll" class="w-4 h-4 rounded accent-red-500 cursor-pointer">
                    <label for="selectAll" class="text-sm font-bold text-gray-700 cursor-pointer">Select All</label>
                    <span id="selectedBadge" class="hidden px-2 py-0.5 bg-red-50 text-red-600 text-xs font-bold rounded-full"></span>
                </div>
                <div class="flex items-center gap-3">
                    <select name="category_id" id="bulkCategorySelect" class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-red-200">
                        <option value="">-- Map to Category --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ ($activeCategory && $cat->slug===$activeCategory) ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold text-white hover:opacity-90 transition-all" style="background:#e8353b">
                        <i class="fas fa-download"></i> Bulk Import
                    </button>
                </div>
            </div>
            @endif

            {{-- Product Grid --}}
            <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 divide-x divide-y divide-gray-50">
                @if(isset($results) && !empty($results['products']))
                    @foreach($results['products'] as $product)
                        @include('admin.cj.products._card', ['product' => $product, 'categories' => $categories, 'activeCategory' => $activeCategory])
                    @endforeach
                @else
                <div class="col-span-6 py-20 text-center">
                    <i class="fas fa-mouse-pointer text-5xl text-gray-100 mb-4 block"></i>
                    <p class="text-gray-600 font-bold text-lg mb-1">Click a category to load trending products</p>
                    <p class="text-sm text-gray-400">Or type a keyword in the search box above</p>
                </div>
                @endif
            </div>

            {{-- Load More --}}
            @if(isset($results) && !empty($results['products']) && ($results['total'] ?? 0) > count($results['products']))
            <div class="p-6 border-t border-gray-50 text-center">
                <button id="loadMoreBtn"
                    data-keyword="{{ $keyword }}"
                    data-page="{{ $results['nextPage'] ?? 3 }}"
                    data-total="{{ $results['total'] ?? 0 }}"
                    class="px-8 py-3 rounded-xl text-sm font-bold text-white hover:opacity-90 transition-all" style="background:#e8353b">
                    <i class="fas fa-plus mr-2"></i>Load More Products
                    <span class="ml-1 text-xs opacity-75">({{ number_format(($results['total'] ?? 0) - count($results['products'])) }} more)</span>
                </button>
            </div>
            @endif

        </div>
    </form>

</div>

{{-- Product card template for JS --}}
<template id="cardTemplate">
    <div class="p-3 hover:bg-gray-50 transition-all relative group card-item">
        <input type="checkbox" name="pids[]" class="product-checkbox absolute top-3 left-3 w-4 h-4 rounded accent-red-500 z-10">
        <div class="relative overflow-hidden rounded-xl mb-2 bg-gray-100" style="aspect-ratio:1/1">
            <img class="card-img w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                 onerror="this.src='https://placehold.co/200x200/f5f5f5/ccc?text=No+Image'">
        </div>
        <p class="card-name text-xs font-bold text-gray-900 line-clamp-2 mb-1 leading-tight"></p>
        <p class="card-cat text-[10px] text-gray-400 mb-2 truncate"></p>
        <div class="flex items-center justify-between mb-2">
            <span class="text-[10px] text-gray-400">Cost: <strong class="card-cost text-gray-700"></strong></span>
            <span class="card-price text-xs font-black" style="color:#e8353b"></span>
        </div>
        <div class="card-import-wrap"></div>
    </div>
</template>

@push('scripts')
<script>
const IMPORT_ROUTE   = "{{ route('admin.cj.products.import') }}";
const LOADMORE_ROUTE = "{{ route('admin.cj.products.load-more') }}";
const CSRF           = "{{ csrf_token() }}";
const CATEGORIES     = @json($categories->map(fn($c)=>['id'=>$c->id,'name'=>$c->name,'slug'=>$c->slug]));
const ACTIVE_CAT     = "{{ $activeCategory }}";

// ── Select All ────────────────────────────────────────────────────────────────
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.product-checkbox:not([disabled])').forEach(cb => cb.checked = this.checked);
    updateSelectedBadge();
});

document.addEventListener('change', e => {
    if (e.target.classList.contains('product-checkbox')) updateSelectedBadge();
});

function updateSelectedBadge() {
    const n = document.querySelectorAll('.product-checkbox:checked').length;
    const badge = document.getElementById('selectedBadge');
    if (n > 0) { badge.textContent = n + ' selected'; badge.classList.remove('hidden'); }
    else badge.classList.add('hidden');
}

// ── Build import form HTML ────────────────────────────────────────────────────
function buildImportForm(pid, alreadyImported) {
    if (alreadyImported) {
        return `<div class="w-full py-1.5 rounded-lg text-[10px] font-bold text-center bg-green-50 text-green-600">
                    <i class="fas fa-check mr-1"></i> Already Imported</div>`;
    }
    const opts = CATEGORIES.map(c =>
        `<option value="${c.id}" ${c.slug===ACTIVE_CAT?'selected':''}>${c.name}</option>`
    ).join('');
    return `<form action="${IMPORT_ROUTE}" method="POST">
        <input type="hidden" name="_token" value="${CSRF}">
        <input type="hidden" name="pid" value="${pid}">
        <select name="category_id" class="w-full text-[10px] border border-gray-200 rounded-lg px-2 py-1 mb-1.5 focus:outline-none bg-gray-50">
            <option value="">-- Category --</option>${opts}
        </select>
        <button type="submit" class="w-full py-1.5 rounded-lg text-[10px] font-bold text-white hover:opacity-90" style="background:#e8353b">
            <i class="fas fa-download mr-1"></i> Import
        </button>
    </form>`;
}

// ── Render product card ───────────────────────────────────────────────────────
function renderCard(p) {
    const tpl  = document.getElementById('cardTemplate').content.cloneNode(true);
    const div  = tpl.querySelector('.card-item');
    const raw  = p.productImage || '';
    const imgUrl = raw.trim().startsWith('[') ? (JSON.parse(raw)[0]||'') : raw;
    const cost = parseFloat(p.sellPrice || p.productPrice || 0);
    const sell = Math.ceil((cost * 83 * 2.5) / 50) * 50 - 1;

    tpl.querySelector('.card-img').src = imgUrl;
    tpl.querySelector('.card-name').textContent = (p.productNameEn||p.productName||'').substring(0,55);
    tpl.querySelector('.card-cat').textContent  = p.categoryName || '';
    tpl.querySelector('.card-cost').textContent = '$' + cost.toFixed(2);
    tpl.querySelector('.card-price').textContent = '₹' + sell.toLocaleString('en-IN');
    tpl.querySelector('.card-import-wrap').innerHTML = buildImportForm(p.pid, p.already_imported);

    const cb = tpl.querySelector('.product-checkbox');
    cb.value = p.pid;
    if (p.already_imported) { cb.disabled = true; cb.style.opacity = '0.3'; }

    return tpl;
}

// ── Load More ─────────────────────────────────────────────────────────────────
document.getElementById('loadMoreBtn')?.addEventListener('click', async function() {
    const btn     = this;
    const keyword = btn.dataset.keyword;
    const page    = parseInt(btn.dataset.page);

    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
    btn.disabled  = true;

    try {
        const res  = await fetch(`${LOADMORE_ROUTE}?keyword=${encodeURIComponent(keyword)}&page=${page}`);
        const data = await res.json();
        const grid = document.getElementById('productGrid');

        data.products.forEach(p => grid.appendChild(renderCard(p)));

        const shown = document.querySelectorAll('.card-item').length;
        document.getElementById('shownCount').textContent = shown;

        if (data.hasMore) {
            btn.dataset.page = data.nextPage;
            btn.disabled = false;
            const remaining = data.total - shown;
            btn.innerHTML = `<i class="fas fa-plus mr-2"></i>Load More Products <span class="ml-1 text-xs opacity-75">(${remaining.toLocaleString()} more)</span>`;
        } else {
            btn.parentElement.remove();
        }
    } catch(e) {
        btn.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i>Error — Try Again';
        btn.disabled = false;
    }
});

// ── Trending Auto-Rotate ──────────────────────────────────────────────────────
// Every 30s, if on a category tab, shuffle visible cards to simulate "trending"
@if($activeCategory)
let rotateTimer = setInterval(() => {
    const grid  = document.getElementById('productGrid');
    const cards = [...grid.querySelectorAll('.card-item')];
    if (cards.length < 4) return;

    // Shuffle first 20 cards randomly
    const slice = cards.slice(0, Math.min(20, cards.length));
    for (let i = slice.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        grid.insertBefore(slice[j], slice[i]);
    }

    // Flash the refresh dot
    const dot = document.getElementById('refreshDot');
    dot.classList.remove('bg-green-400');
    dot.classList.add('bg-yellow-400');
    setTimeout(() => { dot.classList.remove('bg-yellow-400'); dot.classList.add('bg-green-400'); }, 800);

}, 30000);
@endif
</script>
@endpush
@endsection
