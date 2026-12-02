<?php

return [
    // Aktifkan setelah rekening tujuan diverifikasi.
    'enabled' => env('AD_PAYMENT_ENABLED', false),

    'bank_name' => env('AD_PAYMENT_BANK_NAME', ''),
    'account_number' => env('AD_PAYMENT_ACCOUNT_NUMBER', ''),
    'account_holder' => env('AD_PAYMENT_ACCOUNT_HOLDER', ''),

    'ewallet_name' => env('AD_PAYMENT_EWALLET_NAME', ''),
    'ewallet_number' => env('AD_PAYMENT_EWALLET_NUMBER', ''),
];