<?php

return [
    'gateways' => [
        'stripe' => [
            'api_key' => env('STRIPE_KEY'),
            'secret_key' => env('STRIPE_SECRET'),
        ],
        'paypal' => [
            'client_id' => env('PAYPAL_CLIENT_ID'),
            'secret' => env('PAYPAL_SECRET'),
        ],
    ],
];
