<?php

// HiTechCloud ID (OAuth 2.0 / OpenID Connect): configuration of hitechcloud/id-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-id-config

return [
    // API base URL; empty uses the SDK default (https://iam.hitechcloud.vn/api/v1/sso/oauth2).
    'base_url' => env('HITECHCLOUD_ID_URL'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_ID_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_ID_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_ID_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
