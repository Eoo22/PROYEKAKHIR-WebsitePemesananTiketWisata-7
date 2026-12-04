<?php

return [
    'server_key' => env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-placeholder-test-12345'),
    'client_key' => env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-placeholder-test-12345'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => true,
    'is_3ds' => true,
];
