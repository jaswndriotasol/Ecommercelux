@extends('frontend.layouts.app')
@section('title', 'Track Your Order')

@section('content')
<div class="track-page">
    <div class="container">

        {{-- Header --}}
        <div class="track-header">
            <h1 class="track-title">TRACK YOUR ORDER</h1>
            <p class="track-sub">Enter your order number to get real-time updates</p>
        </div>

        {{-- Search Box --}}
        <div class="track-search-wrap">
            <form method="GET" action="{{ route('tracking') }}" class="track-form">
                <div class="track-input-group">
                    <i class="fas fa-search track-input-icon"></i>
                    <input type="text" name="order_number"
                           value="{{ request('order_number') }}"
                           placeholder="Enter Order Number (e.g. ORD-ABC123)"
                           class="track-input">
                    <button type="submit" class="track-btn">Track</button>
                </div>
            </form>
        </div>

        {{-- Error --}}
        @if(isset($error) && $error)
        <div class="track-error">
            <i class="fas fa-exclamation-circle"></i> {{ $error }}
        </div>
        @endif

        {{-- Result --}}
        @if($order && $tracking)
        <div class="track-result">

            {{-- Order Info Bar --}}
            <div class="track-info-bar">
                <div class="track-info-item">
                    <span class="track-info-label">Order Number</span>
                    <span class="track-info-val">#{{ $order->order_number }}</span>
                </div>
                <div class="track-info-item">
                    <span class="track-info-label">Placed On</span>
                    <span class="track-info-val">{{ $order->created_at->format('d M Y') }}</span>
                </div>
                <div class="track-info-item">
                    <span class="track-info-label">Total</span>
                    <span class="track-info-val">₹{{ number_format($order->final_amount) }}</span>
                </div>
                <div class="track-info-item">
                    <span class="track-info-label">Payment</span>
                    <span class="track-info-val track-paid">
                        <i class="fas fa-check-circle"></i> {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
                @if($tracking->tracking_number)
                <div class="track-info-item">
                    <span class="track-info-label">Tracking No.</span>
                    <span class="track-info-val track-mono">{{ $tracking->tracking_number }}</span>
                </div>
                @endif
                @if($tracking->carrier)
                <div class="track-info-item">
                    <span class="track-info-label">Carrier</span>
                    <span class="track-info-val">{{ $tracking->carrier }}</span>
                </div>
                @endif
            </div>

            {{-- Progress Stepper --}}
            <div class="track-stepper-wrap">
                @php
                    $steps = [
                        ['key' => 'pending',          'label' => 'Order Placed',      'icon' => 'fas fa-check'],
                        ['key' => 'processing',       'label' => 'Processing',         'icon' => 'fas fa-cog'],
                        ['key' => 'shipped',          'label' => 'Shipped',            'icon' => 'fas fa-shipping-fast'],
                        ['key' => 'out_for_delivery', 'label' => 'Out for Delivery',   'icon' => 'fas fa-truck'],
                        ['key' => 'delivered',        'label' => 'Delivered',          'icon' => 'fas fa-box-open'],
                    ];
                    $currentStep = $tracking->status_step;
                    if($tracking->status === 'canceled') $currentStep = 0;
                @endphp

                @if($tracking->status === 'canceled')
                <div class="track-canceled">
                    <i class="fas fa-times-circle"></i> This order has been canceled.
                </div>
                @else
                <div class="track-stepper">
                    @foreach($steps as $i => $step)
                    @php $stepNum = $i + 1; $done = $stepNum <= $currentStep; $active = $stepNum === $currentStep; @endphp
                    <div class="track-step {{ $done ? 'done' : '' }} {{ $active ? 'active' : '' }}">
                        <div class="track-step-circle">
                            @if($done && !$active)
                                <i class="fas fa-check"></i>
                            @else
                                <i class="{{ $step['icon'] }}"></i>
                            @endif
                        </div>
                        <span class="track-step-label">{{ $step['label'] }}</span>
                        @if($i < count($steps) - 1)
                        <div class="track-step-line {{ $stepNum < $currentStep ? 'done' : '' }}"></div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Timeline --}}
            @if(!empty($tracking->timeline))
            <div class="track-timeline-wrap">
                <h3 class="track-section-title">Order Timeline</h3>
                <div class="track-timeline">
                    @foreach(array_reverse($tracking->timeline) as $event)
                    @if($event['done'])
                    <div class="track-tl-item">
                        <div class="track-tl-dot {{ $loop->last ? 'first' : '' }}"></div>
                        <div class="track-tl-content">
                            <p class="track-tl-label">{{ $event['label'] }}</p>
                            @if($event['time'])
                            <p class="track-tl-time">{{ $event['time'] }}</p>
                            @endif
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Carrier Track Link --}}
            @if($tracking->tracking_url)
            <div class="track-carrier-link">
                <a href="{{ $tracking->tracking_url }}" target="_blank" class="track-carrier-btn">
                    <i class="fas fa-external-link-alt"></i> Track on {{ $tracking->carrier ?? 'Carrier Website' }}
                </a>
            </div>
            @endif

            {{-- Order Items --}}
            <div class="track-items-wrap">
                <h3 class="track-section-title">Items in this Order</h3>
                <div class="track-items">
                    @foreach($order->items as $item)
                    <div class="track-item">
                        @php
                            $img = $item->product?->main_image;
                            $imgUrl = $img ? (str_starts_with($img,'http') ? $img : asset('assets/images/products/'.$img)) : null;
                        @endphp
                        @if($imgUrl)
                        <img src="{{ $imgUrl }}" alt="{{ $item->product_name }}" class="track-item-img"
                             onerror="this.style.display='none'">
                        @else
                        <div class="track-item-img-placeholder"><i class="fas fa-shoe-prints"></i></div>
                        @endif
                        <div class="track-item-info">
                            <p class="track-item-name">{{ $item->product_name }}</p>
                            <p class="track-item-meta">Qty: {{ $item->quantity }} × ₹{{ number_format($item->price) }}</p>
                        </div>
                        <p class="track-item-total">₹{{ number_format($item->total) }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
        @endif

    </div>
</div>

@push('styles')
<style>
.track-page { padding: 60px 0 80px; background: #fafafa; min-height: 70vh; }
.track-header { text-align: center; margin-bottom: 36px; }
.track-title { font-size: 28px; font-weight: 900; letter-spacing: 3px; color: #111; text-transform: uppercase; margin-bottom: 8px; }
.track-sub { font-size: 13px; color: #888; }

/* Search */
.track-search-wrap { max-width: 600px; margin: 0 auto 32px; }
.track-form { width: 100%; }
.track-input-group { display: flex; align-items: center; background: #fff; border: 2px solid #e8e8e8; border-radius: 4px; overflow: hidden; transition: border-color 0.2s; }
.track-input-group:focus-within { border-color: #e71318; }
.track-input-icon { padding: 0 14px; color: #bbb; font-size: 14px; }
.track-input { flex: 1; height: 52px; border: none; outline: none; font-size: 14px; color: #111; background: transparent; }
.track-btn { height: 52px; padding: 0 28px; background: #e71318; color: #fff; border: none; font-size: 12px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; cursor: pointer; transition: background 0.2s; white-space: nowrap; }
.track-btn:hover { background: #c0101a; }

/* Error */
.track-error { max-width: 600px; margin: 0 auto 24px; background: #fff5f5; border: 1px solid #fecaca; color: #dc2626; padding: 14px 18px; border-radius: 4px; font-size: 13px; font-weight: 600; }

/* Result */
.track-result { max-width: 800px; margin: 0 auto; }

/* Info Bar */
.track-info-bar { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px; background: #e8e8e8; border: 1px solid #e8e8e8; border-radius: 4px; overflow: hidden; margin-bottom: 32px; }
.track-info-item { background: #fff; padding: 16px 20px; }
.track-info-label { display: block; font-size: 10px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #999; margin-bottom: 4px; }
.track-info-val { font-size: 14px; font-weight: 700; color: #111; }
.track-paid { color: #16a34a; }
.track-mono { font-family: monospace; font-size: 13px; }

/* Stepper */
.track-stepper-wrap { background: #fff; border: 1px solid #f0f0f0; border-radius: 4px; padding: 32px 24px; margin-bottom: 24px; }
.track-stepper { display: flex; align-items: flex-start; justify-content: space-between; position: relative; }
.track-step { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; }
.track-step-circle { width: 44px; height: 44px; border-radius: 50%; border: 2px solid #e0e0e0; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 14px; color: #ccc; z-index: 2; transition: all 0.3s; }
.track-step.done .track-step-circle { background: #e71318; border-color: #e71318; color: #fff; }
.track-step.active .track-step-circle { background: #fff; border-color: #e71318; color: #e71318; box-shadow: 0 0 0 4px rgba(231,19,24,0.12); }
.track-step-label { font-size: 11px; font-weight: 700; color: #bbb; margin-top: 8px; text-align: center; letter-spacing: 0.5px; }
.track-step.done .track-step-label, .track-step.active .track-step-label { color: #111; }
.track-step-line { position: absolute; top: 22px; left: 50%; width: 100%; height: 2px; background: #e0e0e0; z-index: 1; }
.track-step-line.done { background: #e71318; }
.track-canceled { text-align: center; padding: 24px; color: #dc2626; font-weight: 700; font-size: 15px; }
.track-canceled i { margin-right: 8px; }

/* Timeline */
.track-timeline-wrap { background: #fff; border: 1px solid #f0f0f0; border-radius: 4px; padding: 24px; margin-bottom: 24px; }
.track-section-title { font-size: 13px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase; color: #111; margin-bottom: 20px; }
.track-timeline { position: relative; padding-left: 24px; }
.track-timeline::before { content: ''; position: absolute; left: 7px; top: 0; bottom: 0; width: 2px; background: #f0f0f0; }
.track-tl-item { position: relative; padding-bottom: 20px; }
.track-tl-item:last-child { padding-bottom: 0; }
.track-tl-dot { position: absolute; left: -20px; top: 4px; width: 12px; height: 12px; border-radius: 50%; background: #e71318; border: 2px solid #fff; box-shadow: 0 0 0 2px #e71318; }
.track-tl-dot.first { background: #111; box-shadow: 0 0 0 2px #111; }
.track-tl-label { font-size: 13px; font-weight: 700; color: #111; }
.track-tl-time { font-size: 11px; color: #999; margin-top: 2px; }

/* Carrier link */
.track-carrier-link { text-align: center; margin-bottom: 24px; }
.track-carrier-btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: #111; color: #fff; font-size: 12px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; text-decoration: none; border-radius: 2px; transition: background 0.2s; }
.track-carrier-btn:hover { background: #e71318; }

/* Items */
.track-items-wrap { background: #fff; border: 1px solid #f0f0f0; border-radius: 4px; padding: 24px; }
.track-items { display: flex; flex-direction: column; gap: 14px; }
.track-item { display: flex; align-items: center; gap: 14px; padding: 12px; background: #fafafa; border-radius: 4px; }
.track-item-img { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; flex-shrink: 0; }
.track-item-img-placeholder { width: 60px; height: 60px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #ccc; flex-shrink: 0; }
.track-item-info { flex: 1; }
.track-item-name { font-size: 13px; font-weight: 600; color: #111; line-height: 1.4; }
.track-item-meta { font-size: 11px; color: #888; margin-top: 3px; }
.track-item-total { font-size: 14px; font-weight: 800; color: #e71318; white-space: nowrap; }

@media(max-width: 768px) {
    .track-info-bar { grid-template-columns: repeat(2, 1fr); }
    .track-stepper { gap: 4px; }
    .track-step-circle { width: 36px; height: 36px; font-size: 12px; }
    .track-step-label { font-size: 9px; }
    .track-step-line { top: 18px; }
}
@media(max-width: 480px) {
    .track-info-bar { grid-template-columns: 1fr 1fr; }
    .track-title { font-size: 20px; }
}
</style>
@endpush
@endsection
