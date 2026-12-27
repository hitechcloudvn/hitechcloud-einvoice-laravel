<?php

// HiTechCloud eInvoice Connect: configuration of hitechcloud/einvoice-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-einvoice-config

return [
    // API base URL; empty uses the SDK default (https://einvoice-connect-api.hitechcloud.vn/api/v1).
    'base_url' => env('HITECHCLOUD_EINVOICE_URL'),

    // API key.
    'key' => env('HITECHCLOUD_EINVOICE_KEY'),

    // API secret used to sign requests (HMAC-SHA256).
    'secret' => env('HITECHCLOUD_EINVOICE_SECRET'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_EINVOICE_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_EINVOICE_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_EINVOICE_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
