<?php

return [
    'mode' => env('SEPAY_MODE', 'sandbox'),

    // SePay Payment Gateway (official flow: POST checkout → SePay → IPN ORDER_PAID)
    'use_payment_gateway' => filter_var(env('SEPAY_USE_PAYMENT_GATEWAY', false), FILTER_VALIDATE_BOOLEAN),
    'merchant_id' => env('SEPAY_MERCHANT_ID', ''),
    'secret_key' => env('SEPAY_SECRET_KEY', ''),
    // BANK_TRANSFER | CARD | NAPAS_BANK_TRANSFER
    'checkout_payment_method' => env('SEPAY_CHECKOUT_PAYMENT_METHOD', 'BANK_TRANSFER'),

    // SePay webhook / IPN verification (dashboard must match these headers)
    'webhook_secret' => env('SEPAY_WEBHOOK_SECRET', ''),
    'local_api_key' => env('SEPAY_LOCAL_API_KEY', ''),

    // Bank account for SePay static QR image (https://qr.sepay.vn/img) when PG checkout is off
    'qr_account_number' => env('SEPAY_QR_ACCOUNT_NUMBER', ''),
    'qr_bank_code' => env('SEPAY_QR_BANK_CODE', ''),
    'qr_bank_name' => env('SEPAY_QR_BANK_NAME', ''),
    'qr_account_name' => env('SEPAY_QR_ACCOUNT_NAME', ''),

    'payment_expire_minutes' => (int) env('PAYMENT_EXPIRE_MINUTES', 15),
    'frontend_payment_poll_interval_ms' => (int) env('FRONTEND_PAYMENT_POLL_INTERVAL_MS', 5000),

    // Temporary default amount for game unlocks (VND)
    'default_game_amount_vnd' => (int) env('DEFAULT_GAME_AMOUNT_VND', 10000),

    // Fixed amount (VND) for QR orders — server ignores client `amount` when set (> 0).
    'fixed_payment_amount_vnd' => (int) env('SEPAY_FIXED_PAYMENT_AMOUNT_VND', 0),

    // Dev/test only: invoice_number = INV-{unix timestamp} (dễ đọc khi test). Tắt trên production.
    'test_invoice_use_timestamp' => filter_var(env('SEPAY_TEST_INVOICE_TIMESTAMP', false), FILTER_VALIDATE_BOOLEAN),
];
