<?php

return [
    'email'      => env('CJ_API_EMAIL'),
    'api_key'    => env('CJ_API_KEY'),
    'base_url'   => env('CJ_API_BASE_URL', 'https://developers.cjdropshipping.com/api2.0/v1'),

    'pricing' => [
        'markup_type'  => env('CJ_MARKUP_TYPE', 'percentage'), // 'percentage' or 'fixed'
        'markup_value' => env('CJ_MARKUP_VALUE', 150),
        'round_price'  => env('CJ_ROUND_PRICE', true),
    ],

    'currency' => [
        'code'         => env('CJ_CURRENCY', 'INR'),
        'usd_to_inr'   => env('CJ_USD_TO_INR', 83),
    ],
];
