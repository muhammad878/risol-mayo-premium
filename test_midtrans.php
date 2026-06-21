<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    \Midtrans\Config::$serverKey    = config('midtrans.server_key');
    \Midtrans\Config::$isProduction = false; // Sandbox
    \Midtrans\Config::$curlOptions  = [
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_HTTPHEADER     => [],
    ];
    
    $params = [
        'transaction_details' => [
            'order_id'     => 'TEST-' . time(),
            'gross_amount' => 10000
        ],
        'item_details' => [
            ['id' => 'ITEM-1', 'price' => 10000, 'quantity' => 1, 'name' => 'Test Item']
        ]
    ];
    
    $token = \Midtrans\Snap::getSnapToken($params);
    echo "TOKEN_SUCCESS:" . $token . "\n";
} catch (\Exception $e) {
    echo "TOKEN_ERROR:" . $e->getMessage() . "\n";
}

