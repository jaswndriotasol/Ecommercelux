<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\StripeService;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class StripeController extends Controller
{
    public function __construct(private StripeService $stripe) {}

    /**
     * Create Stripe Checkout Session from cart
     */
    public function createCheckout(Request $request)
    {
        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $cartItems    = [];
        $totalInr     = 0;
        $orderNumber  = 'ORD-' . strtoupper(uniqid());

        foreach ($cart as $item) {
            $cartItems[] = [
                'name'     => $item['name'],
                'price'    => $item['price'],
                'quantity' => $item['quantity'],
                'image'    => $item['image'] ?? null,
            ];
            $totalInr += $item['price'] * $item['quantity'];
        }

        // Save order number in session for after payment
        Session::put('pending_order_number', $orderNumber);
        Session::put('pending_cart', $cart);
        Session::put('pending_total_inr', $totalInr);

        try {
            $session = $this->stripe->createCheckoutSession($cartItems, $orderNumber, [
                'total_inr' => $totalInr,
            ]);

            return redirect($session->url);

        } catch (\Exception $e) {
            Log::error('Stripe checkout error: ' . $e->getMessage());
            return redirect()->route('checkout')->with('error', 'Payment failed. Please try again.');
        }
    }

    /**
     * Handle successful payment redirect
     */
    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');

        if (!$sessionId) {
            return redirect()->route('home');
        }

        try {
            $stripeSession = $this->stripe->getSession($sessionId);

            if ($stripeSession->payment_status !== 'paid') {
                return redirect()->route('checkout')->with('error', 'Payment not completed.');
            }

            // Create order in DB if not already created
            $orderNumber = Session::get('pending_order_number');
            $cart        = Session::get('pending_cart', []);
            $totalInr    = Session::get('pending_total_inr', 0);

            if ($orderNumber && !Order::where('order_number', $orderNumber)->exists()) {
                $shipping = $stripeSession->shipping_details ?? null;

                $order = Order::create([
                    'order_number'    => $orderNumber,
                    'customer_name'   => $stripeSession->customer_details->name ?? 'Guest',
                    'customer_email'  => $stripeSession->customer_details->email ?? '',
                    'customer_phone'  => $stripeSession->customer_details->phone ?? '',
                    'shipping_address'=> json_encode([
                        'address' => $shipping?->address?->line1 ?? '',
                        'city'    => $shipping?->address?->city ?? '',
                        'state'   => $shipping?->address?->state ?? '',
                        'zip'     => $shipping?->address?->postal_code ?? '',
                        'country' => $shipping?->address?->country ?? 'US',
                    ]),
                    'total_amount'    => $totalInr,
                    'final_amount'    => $totalInr,
                    'payment_method'  => 'stripe',
                    'payment_status'  => 'paid',
                    'order_status'    => 'processing',
                    'stripe_session_id' => $sessionId,
                ]);

                foreach ($cart as $item) {
                    OrderItem::create([
                        'order_id'     => $order->id,
                        'product_id'   => $item['product_id'] ?? null,
                        'product_name' => $item['name'],
                        'quantity'     => $item['quantity'],
                        'price'        => $item['price'],
                        'size'         => $item['size'] ?? null,
                        'total'        => $item['price'] * $item['quantity'],
                    ]);
                }

                // Fire order placed event for CJ auto-submit
                event(new \App\Events\OrderPlaced($order));

                // Clear cart
                Session::forget(['cart', 'pending_order_number', 'pending_cart', 'pending_total_inr']);
            }

            return view('frontend.payment-success', [
                'orderNumber' => $orderNumber,
                'gateway'     => 'stripe',
            ]);

        } catch (\Exception $e) {
            Log::error('Stripe success handler error: ' . $e->getMessage());
            return redirect()->route('home')->with('success', 'Payment received! Order will be processed shortly.');
        }
    }

    /**
     * Stripe Webhook — for server-side payment confirmation
     */
    public function webhook(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');

        try {
            $event = $this->stripe->verifyWebhook($payload, $sigHeader);

            if ($event->type === 'checkout.session.completed') {
                $session = $event->data->object;
                Log::info('Stripe webhook: payment completed', ['order' => $session->metadata->order_number ?? '']);
                // Order creation handled in success() redirect — webhook is backup
            }

            return response()->json(['status' => 'ok']);

        } catch (\Exception $e) {
            Log::error('Stripe webhook error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
