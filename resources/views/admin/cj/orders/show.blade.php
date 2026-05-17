@extends('admin.layouts.admin')

@section('admin_content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">CJ Order Detail</h1>
            <p class="text-sm text-gray-400">Order #{{ $cjOrder->order->order_number ?? $cjOrder->order_id }}</p>
        </div>
        <a href="{{ route('admin.cj.orders.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">← Back</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- CJ Info --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-bold text-gray-700 mb-4">CJ Dropshipping Info</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">CJ Order ID</span><span class="font-mono font-bold">{{ $cjOrder->cj_order_id ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Status</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                        @if($cjOrder->status === 'delivered') bg-green-50 text-green-600
                        @elseif($cjOrder->status === 'shipped') bg-purple-50 text-purple-600
                        @elseif($cjOrder->status === 'processing') bg-yellow-50 text-yellow-600
                        @elseif($cjOrder->status === 'canceled') bg-red-50 text-red-500
                        @else bg-blue-50 text-blue-600 @endif">
                        {{ $cjOrder->status }}
                    </span>
                </div>
                <div class="flex justify-between"><span class="text-gray-500">Tracking No.</span><span class="font-mono font-bold">{{ $cjOrder->tracking_number ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Carrier</span><span class="font-medium">{{ $cjOrder->carrier ?? '—' }}</span></div>
                @if($cjOrder->tracking_url)
                <div class="flex justify-between"><span class="text-gray-500">Track Link</span>
                    <a href="{{ $cjOrder->tracking_url }}" target="_blank" class="text-blue-500 hover:underline text-xs">Track Package →</a>
                </div>
                @endif
                <div class="flex justify-between"><span class="text-gray-500">Submitted At</span><span>{{ $cjOrder->submitted_at?->format('d M Y, H:i') ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Shipped At</span><span>{{ $cjOrder->shipped_at?->format('d M Y, H:i') ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Delivered At</span><span>{{ $cjOrder->delivered_at?->format('d M Y, H:i') ?? '—' }}</span></div>
            </div>
        </div>

        {{-- Order Items --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-bold text-gray-700 mb-4">Order Items</h3>
            <div class="space-y-3">
                @foreach($cjOrder->order->items ?? [] as $item)
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800">{{ $item->product_name }}</p>
                        <p class="text-xs text-gray-400">Qty: {{ $item->quantity }} × ₹{{ number_format($item->price) }}</p>
                    </div>
                    <p class="text-sm font-bold" style="color:#e8353b">₹{{ number_format($item->total) }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Raw CJ Response --}}
    @if($cjOrder->cj_response)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-sm font-bold text-gray-700 mb-3">Raw CJ API Response</h3>
        <pre class="text-xs bg-gray-50 p-4 rounded-xl overflow-x-auto text-gray-600">{{ json_encode($cjOrder->cj_response, JSON_PRETTY_PRINT) }}</pre>
    </div>
    @endif

</div>
@endsection
