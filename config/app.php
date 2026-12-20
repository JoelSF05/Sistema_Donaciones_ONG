<?php

return [
    'name' => env('APP_NAME', 'Sistema de Donaciones Uj Maya'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'logo_ujmaya' => env('LOGO_UJMAYA', 'images/logo-ujmaya.png'),
    'qr_pago' => env('QR_PAGO', 'images/qr-pago.png'),
    'timezone' => 'America/Lima',
    'locale' => 'es',
    'fallback_locale' => 'en',
    'faker_locale' => 'es_PE',
    'key' => env('APP_KEY'),
    'cipher' => 'AES-256-CBC',
    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'file'),
    ],
];
