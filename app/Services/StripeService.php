<?php

namespace App\Services;

use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Checkout\Session;
use Stripe\Webhook;
use Illuminate\Support\Facades\Log;

class StripeService
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Create Stripe Checkout Session (hosted page — works globally incl. USA)
     */
    public function createCheckoutSession(array $cartItems, string $orderNumber, array $metadata = []): Session
    {
        $lineItems = [];

        foreach ($cartItems as $item) {
            // Convert INR to USD for Stripe (Stripe needs USD for international)
            $priceUsd = round(($item['price'] / config('services.stripe.usd_to_inr', 83)) * 100); // cents

            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'usd',
                    'unit_amount'  => max($priceUsd, 50), // min 50 cents
                    'product_data' => [
                        'name'   => $item['name'],
                        'images' => isset($item['image']) && str_starts_with($item['image'], 'http')
                            ? [$item['image']] : [],
                    ],
                ],
                'quantity' => $item['quantity'],
            ];
        }

        return Session::create([
            'payment_method_types' => ['card'],
            'line_items'           => $lineItems,
            'mode'                 => 'payment',
            'success_url'          => route('payment.stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'           => route('checkout'),
            'metadata'             => array_merge($metadata, ['order_number' => $orderNumber]),
            'billing_address_collection' => 'required',
            'shipping_address_collection' => [
                'allowed_countries' => ['US', 'CA', 'GB', 'AU', 'IN', 'SG', 'AE', 'DE', 'FR'],
            ],
        ]);
    }

    /**
     * Retrieve session after payment
     */
    public function getSession(string $sessionId): Session
    {
        return Session::retrieve($sessionId);
    }

    /**
     * Verify webhook signature
     */
    public function verifyWebhook(string $payload, string $sigHeader): \Stripe\Event
    {
        return Webhook::constructEvent($payload, $sigHeader, config('services.stripe.webhook_secret'));
    }
}
