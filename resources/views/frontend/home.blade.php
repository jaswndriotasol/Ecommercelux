@extends('frontend.layouts.app')

@section('title', 'Home - LuxeStore')

@section('content')

{{-- PAGE LOADER --}}
<div id="page-loader">
    <div class="loader-inner">
        <div class="loader-logo">LUXE</div>
        <div class="loader-bar"><div class="loader-bar-fill"></div></div>
    </div>
</div>

<div class="home-page">

    @include('frontend.components.hero-banner')

      {{-- WHY LUXE ROW --}}
    <section class="container p-0">
        <div class="why-luxe-section">
            <div class="wl-row ">
                <div class="wl-row-card reveal" style="transition-delay:0s">
                    <div class="wl-row-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3>Verified Authentic</h3>
                    <p>Every sneaker passes our 30-point authentication check.</p>
                </div>
                <div class="wl-row-card reveal" style="transition-delay:0.1s">
                    <div class="wl-row-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="1" y="3" width="15" height="13" rx="2"/><path d="M16 8h4l3 5v3h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    </div>
                    <h3>2-Day Delivery</h3>
                    <p>Same-day dispatch on all orders placed before 3PM.</p>
                </div>
                <div class="wl-row-card reveal" style="transition-delay:0.2s">
                    <div class="wl-row-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>
                    </div>
                    <h3>Easy Returns</h3>
                    <p>Return within 7 days, no questions asked.</p>
                </div>
                <div class="wl-row-card reveal" style="transition-delay:0.3s">
                    <div class="wl-row-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                    </div>
                    <h3>Exclusive Drops</h3>
                    <p>Early access to limited releases before they sell out.</p>
                </div>
            </div>
        </div>
    </section>

    @include('frontend.components.choose')
    @include('frontend.components.new-arrivals-slider')
    @include('frontend.components.categories-grid')
    @include('frontend.components.filter-product-section')

  

    {{-- FEATURED DROPS --}}
    <!-- <section class="featured-drops-section">
        <div class="container">
            <div class="fd-header reveal">
                <span class="fd-eyebrow">Limited Edition</span>
                <h2 class="fd-title">THIS WEEK'S DROPS</h2>
            </div>
            <div class="fd-grid">
                <div class="fd-card fd-card--large reveal-left">
                    <div class="fd-card-inner" style="background: linear-gradient(135deg, #111111 0%, #1a1a2e 50%, #16213e 100%)">
                        <div class="fd-shoe-visual">
                            <div class="fd-shoe-glow" style="background: radial-gradient(circle, rgba(255,107,53,0.4) 0%, transparent 70%)"></div>
                            <svg viewBox="0 0 300 180" class="fd-shoe-svg">
                                <ellipse cx="150" cy="155" rx="130" ry="12" fill="rgba(255,255,255,0.05)"/>
                                <path d="M40,130 Q60,80 120,70 Q160,65 200,75 Q240,85 260,110 Q270,125 265,135 Q200,145 150,148 Q90,150 40,130Z" fill="#e71318" opacity="0.9"/>
                                <path d="M40,130 Q60,80 120,70 Q160,65 200,75 Q240,85 260,110" fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
                                <path d="M80,125 Q100,95 140,88 Q170,84 200,90" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="8" stroke-linecap="round"/>
                                <path d="M55,128 Q75,100 115,92" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="6" stroke-linecap="round"/>
                                <circle cx="220" cy="100" r="8" fill="rgba(255,255,255,0.1)"/>
                                <circle cx="235" cy="108" r="5" fill="rgba(255,255,255,0.08)"/>
                                <path d="M150,70 L155,50 L160,70" fill="rgba(255,255,255,0.2)"/>
                                <path d="M170,68 L175,45 L180,68" fill="rgba(255,255,255,0.15)"/>
                                <path d="M190,72 L195,52 L200,72" fill="rgba(255,255,255,0.1)"/>
                            </svg>
                        </div>
                        <div class="fd-card-content">
                            <span class="fd-tag">🔥 Hot Drop</span>
                            <h3 class="fd-card-title">PHANTOM X1</h3>
                            <p class="fd-card-sub">Ultra-light performance meets street style</p>
                            <a href="{{ route('shop') }}" class="fd-card-btn">Shop Now →</a>
                        </div>
                    </div>
                </div>

                <div class="fd-right">
                    <div class="fd-card fd-card--small reveal" style="transition-delay:0.1s">
                        <div class="fd-card-inner" style="background: linear-gradient(135deg, #f8f8f8 0%, #ececec 100%)">
                            <div class="fd-shoe-visual">
                                <svg viewBox="0 0 300 180" class="fd-shoe-svg">
                                    <ellipse cx="150" cy="155" rx="130" ry="12" fill="rgba(0,0,0,0.05)"/>
                                    <path d="M40,130 Q60,80 120,70 Q160,65 200,75 Q240,85 260,110 Q270,125 265,135 Q200,145 150,148 Q90,150 40,130Z" fill="#0a0a0a" opacity="0.85"/>
                                    <path d="M80,125 Q100,95 140,88 Q170,84 200,90" fill="none" stroke="rgba(255,107,53,0.6)" stroke-width="8" stroke-linecap="round"/>
                                    <path d="M55,128 Q75,100 115,92" fill="none" stroke="rgba(255,107,53,0.4)" stroke-width="6" stroke-linecap="round"/>
                                    <path d="M150,70 L155,50 L160,70" fill="rgba(0,0,0,0.3)"/>
                                    <path d="M170,68 L175,45 L180,68" fill="rgba(0,0,0,0.2)"/>
                                </svg>
                            </div>
                            <div class="fd-card-content">
                                <span class="fd-tag fd-tag--dark">New</span>
                                <h3 class="fd-card-title fd-card-title--dark">SHADOW RUN</h3>
                                <a href="{{ route('shop') }}" class="fd-card-btn fd-card-btn--dark">Explore →</a>
                            </div>
                        </div>
                    </div>

                    <div class="fd-card fd-card--small reveal" style="transition-delay:0.2s">
                        <div class="fd-card-inner" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%)">
                            <div class="fd-shoe-visual">
                                <svg viewBox="0 0 300 180" class="fd-shoe-svg">
                                    <ellipse cx="150" cy="155" rx="130" ry="12" fill="rgba(255,255,255,0.03)"/>
                                    <path d="M40,130 Q60,80 120,70 Q160,65 200,75 Q240,85 260,110 Q270,125 265,135 Q200,145 150,148 Q90,150 40,130Z" fill="#ffffff" opacity="0.9"/>
                                    <path d="M80,125 Q100,95 140,88 Q170,84 200,90" fill="none" stroke="rgba(255,107,53,0.8)" stroke-width="8" stroke-linecap="round"/>
                                    <path d="M55,128 Q75,100 115,92" fill="none" stroke="rgba(255,107,53,0.5)" stroke-width="6" stroke-linecap="round"/>
                                    <path d="M150,70 L155,50 L160,70" fill="rgba(255,255,255,0.5)"/>
                                    <path d="M170,68 L175,45 L180,68" fill="rgba(255,255,255,0.3)"/>
                                </svg>
                            </div>
                            <div class="fd-card-content">
                                <span class="fd-tag">Limited</span>
                                <h3 class="fd-card-title">CLOUD FORCE</h3>
                                <a href="{{ route('shop') }}" class="fd-card-btn">Explore →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    {{-- REELS SECTION --}}
    <!-- <section class="reels-section">
        <div class="container">
            <div class="reels-header reveal">
                <p class="reels-eyebrow">@luxestore</p>
                <h2 class="reels-title">AS SEEN ON INSTAGRAM</h2>
            </div>
            <div class="reels-grid">
                @forelse($reels as $index => $reel)
                <div class="reel-card reveal" style="transition-delay:{{ $index * 0.08 }}s">
                    <div class="reel-inner">
                        <img src="{{ asset('assets/images/reels/' . $reel->thumbnail) }}" alt="Reel {{ $index + 1 }}" class="reel-img">
                        <div class="reel-overlay">
                            <div class="reel-play">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="#fff"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                            <div class="reel-meta">
                                @if($reel->likes)<span class="reel-likes">❤ {{ $reel->likes }}</span>@endif
                            </div>
                        </div>
                        <div class="reel-badge">Reel</div>
                    </div>
                </div>
                @empty
                @endforelse
            </div>
            <div class="reels-follow reveal">
                <a href="#" class="reels-follow-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    Follow @luxestore
                </a>
            </div>
        </div>
    </section> -->

</div>

    {{-- SNEAKERS SECTION --}}
    @if(isset($sneakers) && $sneakers->count())
    <section class="sneakers-section">
        <div class="container">

            {{-- Women Sneakers --}}
            @if(isset($womenSneakers) && $womenSneakers->count())
            <div class="sneakers-header reveal">
                <p class="sneakers-eyebrow">Women's Collection</p>
                <h2 class="sneakers-title">WOMEN SNEAKERS</h2>
                <p class="sneakers-sub">Stylish & comfortable picks for her</p>
            </div>
            <div class="sneakers-grid">
                @foreach($womenSneakers as $i => $product)
                <a href="{{ route('products.show', $product->slug) }}" class="sneaker-card reveal" style="transition-delay:{{ ($i % 4) * 0.07 }}s">
                    <div class="sneaker-img-wrap">
                        <img src="{{ $product->main_image }}" alt="{{ $product->name }}" class="sneaker-img" loading="lazy"
                             onerror="this.src='https://placehold.co/400x500/f5f5f5/999?text=No+Image'">
                        <div class="sneaker-overlay"><span class="sneaker-cta">Shop Now</span></div>
                        @if($i < 2)<span class="sneaker-badge">New</span>@endif
                    </div>
                    <div class="sneaker-info">
                        <p class="sneaker-name">{{ Str::limit($product->name, 40) }}</p>
                        <p class="sneaker-price">₹{{ number_format($product->price) }}</p>
                    </div>
                </a>
                @endforeach
            </div>
            <div class="sneakers-footer reveal" style="margin-bottom:60px">
                <a href="{{ route('shop') }}?category=women-sneakers" class="sneakers-view-all">View All Women Sneakers →</a>
            </div>
            @endif

            {{-- Men Sneakers --}}
            @if(isset($menSneakers) && $menSneakers->count())
            <div class="sneakers-header reveal">
                <p class="sneakers-eyebrow">Men's Collection</p>
                <h2 class="sneakers-title">MEN SNEAKERS</h2>
                <p class="sneakers-sub">Bold styles built for performance</p>
            </div>
            <div class="sneakers-grid">
                @foreach($menSneakers as $i => $product)
                <a href="{{ route('products.show', $product->slug) }}" class="sneaker-card reveal" style="transition-delay:{{ ($i % 4) * 0.07 }}s">
                    <div class="sneaker-img-wrap">
                        <img src="{{ $product->main_image }}" alt="{{ $product->name }}" class="sneaker-img" loading="lazy"
                             onerror="this.src='https://placehold.co/400x500/f5f5f5/999?text=No+Image'">
                        <div class="sneaker-overlay"><span class="sneaker-cta">Shop Now</span></div>
                        @if($i < 2)<span class="sneaker-badge">New</span>@endif
                    </div>
                    <div class="sneaker-info">
                        <p class="sneaker-name">{{ Str::limit($product->name, 40) }}</p>
                        <p class="sneaker-price">₹{{ number_format($product->price) }}</p>
                    </div>
                </a>
                @endforeach
            </div>
            <div class="sneakers-footer reveal">
                <a href="{{ route('shop') }}?category=men-sneakers" class="sneakers-view-all">View All Men Sneakers →</a>
            </div>
            @endif

        </div>
    </section>
    @endif

    {{-- LACE IMAGE STRIP --}}
    <section class="lace-strip">
        <div class="lace-strip-grid">
            <div class="lace-strip-item"><img src="{{ asset('assets/images/lace/nb1.jpg') }}" alt="Lace 1"></div>
            <div class="lace-strip-item"><img src="{{ asset('assets/images/lace/nb2.png') }}" alt="Lace 2"></div>
            <div class="lace-strip-item"><img src="{{ asset('assets/images/lace/nb3.jpg') }}" alt="Lace 3"></div>
            <div class="lace-strip-item"><img src="{{ asset('assets/images/lace/nb4.jpg') }}" alt="Lace 4"></div>
        </div>
    </section>

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/product-card.css') }}">
<style>
/* ── LOADER ─────────────────────────────────────────────── */
#page-loader {
    position: fixed; inset: 0; background: #111111; z-index: 99999;
    display: flex; align-items: center; justify-content: center;
    transition: opacity 0.6s ease, visibility 0.6s ease;
}
#page-loader.hide { opacity: 0; visibility: hidden; pointer-events: none; }
.loader-inner { text-align: center; }
.loader-logo {
    font-size: 36px; font-weight: 900; letter-spacing: 12px; color: #fff;
    margin-bottom: 24px; animation: loaderPulse 1.4s ease-in-out infinite;
}
@keyframes loaderPulse { 0%,100%{opacity:1} 50%{opacity:0.3} }
.loader-bar { width: 160px; height: 2px; background: rgba(255,255,255,0.15); margin: 0 auto; overflow: hidden; }
.loader-bar-fill { height: 100%; width: 0%; background: #e71318; animation: loaderFill 1.2s ease forwards; }
@keyframes loaderFill { to { width: 100%; } }

/* ── SCROLL REVEAL ──────────────────────────────────────── */
.reveal { opacity:0; transform:translateY(36px); transition:opacity .7s cubic-bezier(.22,1,.36,1),transform .7s cubic-bezier(.22,1,.36,1); }
.reveal.visible { opacity:1; transform:translateY(0); }
.reveal-left { opacity:0; transform:translateX(-40px); transition:opacity .7s cubic-bezier(.22,1,.36,1),transform .7s cubic-bezier(.22,1,.36,1); }
.reveal-left.visible { opacity:1; transform:translateX(0); }
.reveal-right { opacity:0; transform:translateX(40px); transition:opacity .7s cubic-bezier(.22,1,.36,1),transform .7s cubic-bezier(.22,1,.36,1); }
.reveal-right.visible { opacity:1; transform:translateX(0); }

/* ── SECTION TITLES ─────────────────────────────────────── */
.na-title,.categories-title h2,.choose-title h2 { position:relative; display:inline-block; }
.na-title::after,.categories-title h2::after,.choose-title h2::after {
    content:''; position:absolute; bottom:-6px; left:50%; transform:translateX(-50%);
    width:40px; height:2px; background:#e71318; transition:width .4s ease;
}
.na-header:hover .na-title::after,.categories-title:hover h2::after,.choose-title:hover h2::after { width:100%; }

/* ── CHOOSE ─────────────────────────────────────────────── */
.choose-section { padding: 0px 0px 70px 0px; }
.choose-item { position:relative; overflow:hidden; }
.choose-item::after { content:''; position:absolute; inset:0; background:linear-gradient(to top,rgba(0,0,0,.35) 0%,transparent 60%); opacity:0; transition:opacity .4s ease; }
.choose-item:hover::after { opacity:1; }
.choose-image img { transition:transform 1s cubic-bezier(.4,0,.2,1); }
.choose-item:hover .choose-image img { transform:scale(1.06); }

/* ── CATEGORIES / NA / FP ───────────────────────────────── */
.categories-grid-section { padding:0px 0px 70px 0px; }
.na-section { padding:0px 0px 70px 0px; }
.fp-section { padding-bottom:80px; }

/* ── MARQUEE ────────────────────────────────────────────── */
.marquee-strip { background:#111111; color:#fff; overflow:hidden; padding:13px 0; white-space:nowrap; }
.marquee-track { display:inline-flex; animation:marqueeScroll 28s linear infinite; }
.marquee-strip:hover .marquee-track { animation-play-state:paused; }
.marquee-item { font-size:11px; font-weight:700; letter-spacing:2.5px; text-transform:uppercase; padding:0 32px; opacity:.9; }
.marquee-dot { color:#888; margin-left:32px; }
@keyframes marqueeScroll { from{transform:translateX(0)} to{transform:translateX(-50%)} }

/* ── WHY LUXE ROW ───────────────────────────────────────── */
.why-luxe-section { background: #e8f8f8; margin: 50px 0; }
.wl-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 0; }
.wl-row-card { padding: 25px 32px; border-right: 1px solid rgba(255,255,255,0.06); display: flex; flex-direction: column; align-items: flex-start; gap: 5px; transition: background 0.3s ease; }
.wl-row-card:last-child { border-right: none; }
.wl-row-card:hover { background: rgba(255,255,255,0.04); }
.wl-row-icon { width: 52px; height: 52px; border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; color: #e71318; transition: all 0.3s ease; }
.wl-row-card:hover .wl-row-icon { background: #e71318; color: #fff; border-color: #e71318; }
.wl-row-card h3 { font-size: 14px; font-weight: 800; color: #111111; letter-spacing: 0.5px; margin: 0; }
.wl-row-card p { font-size: 12px; color: #111111; line-height: 1.7; margin: 0; }
@media(max-width:1024px) { .wl-row { grid-template-columns: repeat(2,1fr); } .wl-row-card { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.06); } }
@media(max-width:480px) { .wl-row { grid-template-columns: 1fr; } }

/* ── FEATURED DROPS ─────────────────────────────────────── */
.featured-drops-section { padding: 90px 0; background: #F5F5F2; }
.fd-header { text-align: center; margin-bottom: 48px; }
.fd-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 3px; color: #e71318; text-transform: uppercase; display: block; margin-bottom: 10px; }
.fd-title { font-size: 28px; font-weight: 900; letter-spacing: 2px; color: #111111; text-transform: uppercase; }
.fd-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 16px; }
.fd-right { display: flex; flex-direction: column; gap: 16px; }
.fd-card { border-radius: 28px; overflow: hidden; cursor: pointer; }
.fd-card--large { height: 420px; }
.fd-card--small { flex: 1; }
.fd-card-inner { height: 100%; padding: 32px; display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden; transition: transform 0.4s ease; }
.fd-card:hover .fd-card-inner { transform: scale(1.02); }
.fd-shoe-visual { position: absolute; right: -20px; bottom: 60px; width: 85%; opacity: 0.9; }
.fd-card--small .fd-shoe-visual { width: 90%; bottom: 40px; right: -10px; }
.fd-shoe-glow { position: absolute; inset: 0; pointer-events: none; }
.fd-shoe-svg { width: 100%; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.4)); }
.fd-card-content { position: relative; z-index: 2; }
.fd-tag { display: inline-block; background: rgba(255,255,255,0.15); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.2); color: #fff; font-size: 10px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; padding: 5px 12px; border-radius: 20px; margin-bottom: 12px; }
.fd-tag--dark { background: rgba(235,62,37,0.15); border-color: rgba(235,62,37,0.3); color: #111111; }
.fd-card-title { font-size: 28px; font-weight: 900; color: #fff; letter-spacing: 1px; margin-bottom: 8px; }
.fd-card--large .fd-card-title { font-size: 36px; }
.fd-card-title--dark { color: #111111; }
.fd-card-sub { font-size: 13px; color: rgba(255,255,255,0.6); margin-bottom: 20px; }
.fd-card-btn { display: inline-flex; align-items: center; gap: 6px; background: #e71318; color: #fff; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; padding: 10px 20px; border-radius: 20px; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 4px 16px rgba(231,19,24,0.35); }
.fd-card-btn:hover { background: #111111; box-shadow: none; }
.fd-card-btn--dark { background: #111111; color: #fff; }
.fd-card-btn--dark:hover { background: #e71318; }
@media(max-width:768px) { .fd-grid { grid-template-columns: 1fr; } .fd-card--large { height: 320px; } }

/* ── REELS SECTION ──────────────────────────────────────── */
.reels-section { padding:90px 0 100px; background:#F5F5F2; }
.reels-header { text-align:center; margin-bottom:48px; }
.reels-eyebrow { font-size:12px; font-weight:700; letter-spacing:3px; color:#999; margin-bottom:10px; text-transform:uppercase; }
.reels-title { font-size:26px; font-weight:900; letter-spacing:2px; color:#111111; text-transform:uppercase; }
.reels-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:36px; }
.reel-card { cursor:pointer; }
.reel-inner { position:relative; aspect-ratio:9/16; overflow:hidden; background:#111; }
.reel-img { width:100%; height:100%; object-fit:cover; display:block; transition:transform .6s cubic-bezier(.25,.46,.45,.94),filter .4s ease; filter:brightness(.85); }
.reel-card:hover .reel-img { transform:scale(1.06); filter:brightness(.55); }
.reel-overlay { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; opacity:0; transition:opacity .35s ease; }
.reel-card:hover .reel-overlay { opacity:1; }
.reel-play { width:60px; height:60px; border:2px solid rgba(255,255,255,.85); border-radius:50%; display:flex; align-items:center; justify-content:center; margin-bottom:12px; transform:scale(.8); transition:transform .3s ease; }
.reel-card:hover .reel-play { transform:scale(1); }
.reel-meta { position:absolute; bottom:14px; left:14px; }
.reel-likes { font-size:12px; font-weight:700; color:#fff; letter-spacing:.5px; }
.reel-badge { position:absolute; top:12px; left:12px; background:rgba(255,255,255,.15); backdrop-filter:blur(6px); border:1px solid rgba(255,255,255,.25); color:#fff; font-size:10px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; padding:4px 10px; }
.reels-follow { text-align:center; }
.reels-follow-btn { display:inline-flex; align-items:center; gap:10px; height:48px; padding:0 32px; border:1.5px solid #111111; color:#111111; font-size:12px; font-weight:700; letter-spacing:2px; text-transform:uppercase; text-decoration:none; transition:all .3s ease; border-radius:2px; }
.reels-follow-btn:hover { background:#e71318; color:#fff; border-color:#e71318; }
@media(max-width:1024px) { .reels-grid { grid-template-columns:repeat(2,1fr); } }
@media(max-width:480px) { .reels-grid { grid-template-columns:repeat(2,1fr); gap:8px; } }

/* SNEAKERS SECTION */
.sneakers-section { padding: 80px 0; background: #fff; }
.sneakers-header { text-align: center; margin-bottom: 48px; }
.sneakers-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 4px; text-transform: uppercase; color: #e71318; margin-bottom: 10px; }
.sneakers-title { font-size: 32px; font-weight: 900; letter-spacing: 3px; color: #111; text-transform: uppercase; margin-bottom: 10px; }
.sneakers-sub { font-size: 13px; color: #888; }
.sneakers-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
.sneaker-card { text-decoration: none; color: inherit; display: block; }
.sneaker-img-wrap { position: relative; overflow: hidden; aspect-ratio: 3/4; background: #f5f5f5; border-radius: 4px; }
.sneaker-img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.6s cubic-bezier(.4,0,.2,1); }
.sneaker-card:hover .sneaker-img { transform: scale(1.07); }
.sneaker-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.38); display: flex; align-items: flex-end; justify-content: center; padding-bottom: 20px; opacity: 0; transition: opacity 0.3s ease; }
.sneaker-card:hover .sneaker-overlay { opacity: 1; }
.sneaker-cta { background: #fff; color: #111; font-size: 11px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; padding: 10px 24px; }
.sneaker-badge { position: absolute; top: 12px; left: 12px; background: #e71318; color: #fff; font-size: 9px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; padding: 4px 10px; }
.sneaker-info { padding: 12px 2px 0; }
.sneaker-name { font-size: 12px; font-weight: 600; color: #111; line-height: 1.5; margin-bottom: 4px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.sneaker-price { font-size: 14px; font-weight: 800; color: #e71318; }
.sneakers-footer { text-align: center; margin-top: 44px; }
.sneakers-view-all { display: inline-block; font-size: 12px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; color: #111; border-bottom: 2px solid #e71318; padding-bottom: 3px; text-decoration: none; transition: color 0.2s; }
.sneakers-view-all:hover { color: #e71318; }
@media(max-width:1200px) { .sneakers-grid { grid-template-columns: repeat(4,1fr); gap:14px; } }
@media(max-width:900px)  { .sneakers-grid { grid-template-columns: repeat(3,1fr); } }
@media(max-width:600px)  { .sneakers-grid { grid-template-columns: repeat(2,1fr); gap:10px; } .sneakers-title { font-size:22px; } }

/* LACE STRIP */
.lace-strip { padding: 0; }
.lace-strip-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px;}
.lace-strip-item { overflow: hidden; aspect-ratio: 3/4; position: relative; }
.lace-strip-item::after { content: ''; position: absolute; inset: 0; background: #00000080; }
.lace-strip-item img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.6s ease; }
.lace-strip-item:hover img { transform: scale(1.05); }
@media(max-width:768px) { .lace-strip-grid { grid-template-columns: repeat(2, 1fr); } }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const loader = document.getElementById('page-loader');
    setTimeout(() => loader.classList.add('hide'), 1400);

    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => entry.target.classList.add('visible'), i * 80);
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => io.observe(el));
});
</script>
@endpush
