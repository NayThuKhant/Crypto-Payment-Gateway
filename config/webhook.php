<?php

return [

    'signature_header_name' => env('WEBHOOK_SIGNATURE_HEADER', 'X-Signature'),

    'max_attempts' => env('WEBHOOK_MAX_ATTEMPTS', 3),

    'queue' => env('WEBHOOK_QUEUE', 'default'),

    // Retry delay in seconds (exponential backoff)
    'retry_delays' => array_map('intval', explode(',', env('WEBHOOK_RETRY_DELAYS', '60,300,900'))),
    // Default values: 1 minute, 5 minutes, 15 minutes for first, second and third retry respectively

    // Maximum time to wait for webhook response
    'timeout' => env('WEBHOOK_TIMEOUT', 10),

    // Maximum number of pending webhooks to process at once
    'batch_size' => env('WEBHOOK_BATCH_SIZE', 100),
];
