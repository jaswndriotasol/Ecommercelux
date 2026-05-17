@extends('admin.layouts.admin')

@section('admin_content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 line-clamp-1">{{ $cjProduct->name }}</h1>
            <p class="text-sm text-gray-400">CJ PID: {{ $cjProduct->cj_pid }}</p>
        </div>
        <div class="flex items-center gap-3">
            @if(!$cjProduct->is_published)
            <form action="{{ route('admin.cj.products.publish', $cjProduct) }}" method="POST">
                @csrf
                <button class="px-4 py-2 rounded-lg text-sm font-bold text-white bg-green-500 hover:bg-green-600 transition-all">
                    <i class="fas fa-upload mr-1"></i> Publish to Store
                </button>
            </form>
            @else
            <a href="{{ route('admin.products.edit', $cjProduct->product_id) }}" class="px-4 py-2 rounded-lg text-sm font-bold text-white transition-all" style="background:#e8353b">
                <i class="fas fa-edit mr-1"></i> Edit Product
            </a>
            @endif
            <a href="{{ route('admin.cj.products.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">← Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Images --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-sm font-bold text-gray-700 mb-4">Images</h3>
            @if($cjProduct->main_image)
            <img src="{{ str_starts_with($cjProduct->main_image, 'http') ? $cjProduct->main_image : asset('assets/images/cj-products/' . $cjProduct->main_image) }}"
                 class="w-full h-56 object-cover rounded-xl mb-3">
            @endif
            <div class="grid grid-cols-4 gap-2">
                @foreach(($cjProduct->images ?? []) as $img)
                <img src="{{ str_starts_with($img, 'http') ? $img : asset('assets/images/cj-products/' . $img) }}"
                     class="w-full h-16 object-cover rounded-lg">
                @endforeach
            </div>
        </div>

        {{-- Pricing & Info --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="text-sm font-bold text-gray-700 mb-4">Pricing</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">CJ Cost (USD)</span>
                        <span class="text-sm font-bold">${{ $cjProduct->cj_price }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Cost in INR</span>
                        <span class="text-sm font-bold">₹{{ number_format($cjProduct->cj_price * config('cj.currency.usd_to_inr')) }}</span>
                    </div>
                    <div class="flex justify-between border-t pt-3">
                        <span class="text-sm text-gray-500">Selling Price</span>
                        <span class="text-sm font-black" style="color:#e8353b">₹{{ number_format($cjProduct->sell_price) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Profit</span>
                        <span class="text-sm font-bold text-green-600">₹{{ number_format($cjProduct->profit) }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="text-sm font-bold text-gray-700 mb-4">Details</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">SKU</span><span class="font-medium">{{ $cjProduct->sku ?? 'N/A' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Stock</span><span class="font-medium">{{ $cjProduct->stock }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Category</span><span class="font-medium">{{ $cjProduct->category_name ?? 'N/A' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Last Synced</span><span class="font-medium">{{ $cjProduct->last_synced_at?->diffForHumans() ?? 'Never' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Published</span>
                        <span class="font-bold {{ $cjProduct->is_published ? 'text-green-600' : 'text-gray-400' }}">
                            {{ $cjProduct->is_published ? 'Yes' : 'No' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Variants --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-sm font-bold text-gray-700 mb-4">Variants ({{ $cjProduct->variants->count() }})</h3>
            <div class="space-y-2 max-h-96 overflow-y-auto">
                @forelse($cjProduct->variants as $v)
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                    @if($v->image)
                    <img src="{{ $v->image }}" class="w-10 h-10 rounded-lg object-cover">
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-gray-800 truncate">{{ $v->name ?? $v->sku }}</p>
                        <div class="flex gap-2 mt-0.5">
                            @if($v->size)<span class="text-[10px] bg-white border border-gray-200 px-1.5 py-0.5 rounded">{{ $v->size }}</span>@endif
                            @if($v->color)<span class="text-[10px] bg-white border border-gray-200 px-1.5 py-0.5 rounded">{{ $v->color }}</span>@endif
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-bold" style="color:#e8353b">₹{{ number_format($v->sell_price) }}</p>
                        <p class="text-[10px] text-gray-400">Stock: {{ $v->stock }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-4">No variants found.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
