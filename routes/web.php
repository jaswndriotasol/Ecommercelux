<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Frontend\ProductController;

// ─── Frontend Routes ───────────────────────────────────────────────────────────

Route::get('/', function () {
    $reels      = \App\Models\InstagramReel::where('status', true)->orderBy('sort_order')->get();
    $womenSneakers = \App\Models\Product::where('status', true)
        ->whereHas('category', fn($q) => $q->where('slug', 'women-sneakers'))
        ->latest()->take(8)->get();
    $menSneakers = \App\Models\Product::where('status', true)
        ->whereHas('category', fn($q) => $q->where('slug', 'men-sneakers'))
        ->latest()->take(8)->get();
    $sneakers = $womenSneakers->merge($menSneakers);
    return view('frontend.home', compact('reels', 'sneakers', 'womenSneakers', 'menSneakers'));
})->name('home');

// Shop Routes
Route::get('/shop', [ProductController::class, 'index'])->name('shop');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/cart', function () {
    return view('frontend.cart.index');
})->name('cart');

Route::get('/checkout', function () {
    return view('frontend.checkout');
})->name('checkout');

// Payment Routes
Route::post('/payment/create-order', [\App\Http\Controllers\Frontend\PaymentController::class, 'createOrder'])->name('payment.create');
Route::post('/payment/verify', [\App\Http\Controllers\Frontend\PaymentController::class, 'verifyPayment'])->name('payment.verify');
Route::get('/payment/success', function () {
    return view('frontend.payment-success');
})->name('payment.success');

// Stripe Routes (International)
Route::post('/payment/stripe/checkout', [\App\Http\Controllers\Frontend\StripeController::class, 'createCheckout'])->name('payment.stripe.checkout');
Route::get('/payment/stripe/success', [\App\Http\Controllers\Frontend\StripeController::class, 'success'])->name('payment.stripe.success');
Route::post('/payment/stripe/webhook', [\App\Http\Controllers\Frontend\StripeController::class, 'webhook'])->name('payment.stripe.webhook')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

Route::get('/track', [\App\Http\Controllers\Frontend\TrackingController::class, 'index'])->name('tracking');
Route::get('/track/{orderId}', [\App\Http\Controllers\Frontend\TrackingController::class, 'myOrder'])->name('tracking.order')->middleware('customer.auth');

Route::get('/wishlist', function () {
    return view('frontend.wishlist');
})->name('wishlist');

Route::get('/account', function () {
    return view('frontend.account');
})->name('account');

Route::get('/contact', function () {
    return view('frontend.contact');
})->name('contact');

Route::get('/about', function () {
    return view('frontend.about');
})->name('about');

// ─── Admin Routes ───────────────────────────────────────────────────────────

Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Login
    Route::get('/login', function () {
        return view('admin.auth.login');
    })->name('login');

    Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');

    // Protected Admin Routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        // Products CRUD
        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
        Route::post('/products/bulk-delete', [\App\Http\Controllers\Admin\ProductController::class, 'bulkDelete'])->name('products.bulk-delete');

        // Categories CRUD
        Route::post('/categories/{category}/toggle-status', [\App\Http\Controllers\Admin\CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

        // Customers Management
        Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class)->only(['index', 'show', 'destroy']);
        
        // Orders
        Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');

        // Instagram Reels
        Route::get('/reels', [\App\Http\Controllers\Admin\InstagramReelController::class, 'index'])->name('reels.index');
        Route::post('/reels', [\App\Http\Controllers\Admin\InstagramReelController::class, 'store'])->name('reels.store');
        Route::delete('/reels/{instagramReel}', [\App\Http\Controllers\Admin\InstagramReelController::class, 'destroy'])->name('reels.destroy');

        // ─── CJ Dropshipping ───────────────────────────────────────────────────
        Route::prefix('cj')->name('cj.')->group(function () {
            // Products
            Route::get('/products', [\App\Http\Controllers\Admin\CjProductController::class, 'index'])->name('products.index');
            Route::get('/products/search', [\App\Http\Controllers\Admin\CjProductController::class, 'search'])->name('products.search');
            Route::get('/products/load-more', [\App\Http\Controllers\Admin\CjProductController::class, 'loadMore'])->name('products.load-more');
            Route::get('/products/{cjProduct}', [\App\Http\Controllers\Admin\CjProductController::class, 'show'])->name('products.show');
            Route::post('/products/import', [\App\Http\Controllers\Admin\CjProductController::class, 'import'])->name('products.import');
            Route::post('/products/bulk-import', [\App\Http\Controllers\Admin\CjProductController::class, 'bulkImport'])->name('products.bulk-import');
            Route::post('/products/{cjProduct}/publish', [\App\Http\Controllers\Admin\CjProductController::class, 'publish'])->name('products.publish');
            Route::post('/products/sync-stock', [\App\Http\Controllers\Admin\CjProductController::class, 'syncStock'])->name('products.sync-stock');
            Route::delete('/products/{cjProduct}', [\App\Http\Controllers\Admin\CjProductController::class, 'destroy'])->name('products.destroy');
            Route::post('/products/bulk-delete', [\App\Http\Controllers\Admin\CjProductController::class, 'bulkDelete'])->name('products.bulk-delete');
            Route::post('/products/bulk-publish', [\App\Http\Controllers\Admin\CjProductController::class, 'bulkPublish'])->name('products.bulk-publish');

            // Orders
            Route::get('/orders', [\App\Http\Controllers\Admin\CjOrderController::class, 'index'])->name('orders.index');
            Route::get('/orders/{cjOrder}', [\App\Http\Controllers\Admin\CjOrderController::class, 'show'])->name('orders.show');
            Route::post('/orders/{orderId}/submit', [\App\Http\Controllers\Admin\CjOrderController::class, 'submit'])->name('orders.submit');
            Route::post('/orders/sync-statuses', [\App\Http\Controllers\Admin\CjOrderController::class, 'syncStatuses'])->name('orders.sync');

            // Logs
            Route::get('/logs', [\App\Http\Controllers\Admin\CjOrderController::class, 'logs'])->name('logs');
        });
    });
});

use App\Http\Controllers\Frontend\CustomerAuthController;
use App\Http\Controllers\Frontend\CustomerAccountController;

// Customer Auth Routes
Route::post('/customer/send-otp', [CustomerAuthController::class, 'sendOtp'])->name('customer.sendOtp');
Route::post('/customer/verify-otp', [CustomerAuthController::class, 'verifyOtp'])->name('customer.verifyOtp');
Route::post('/customer/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

// Protected Customer Routes
Route::middleware(['customer.auth'])->group(function () {
    Route::get('/my-account', [CustomerAccountController::class, 'index'])->name('customer.account');
    Route::get('/my-account/profile', [CustomerAccountController::class, 'profile'])->name('customer.profile');
    Route::post('/my-account/profile/update', [CustomerAccountController::class, 'updateProfile'])->name('customer.profile.update');
    Route::get('/my-account/addresses', [CustomerAccountController::class, 'addresses'])->name('customer.addresses');
    Route::post('/my-account/addresses/store', [CustomerAccountController::class, 'storeAddress'])->name('customer.addresses.store');
    Route::get('/my-account/orders', [CustomerAccountController::class, 'orders'])->name('customer.orders');
});
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.post');

Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
