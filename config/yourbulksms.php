<?php

return [
    /*
    |--------------------------------------------------------------------------
    | YourBulkSms API Authentication Key
    |--------------------------------------------------------------------------
    |
    | The authentication key used to verify your API requests.
    |
    */
    'authkey' => env('YOURBULKSMS_AUTHKEY', 'YOUR_AUTH_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Default Sender ID
    |--------------------------------------------------------------------------
    |
    | The default 6-character sender ID that will be used.
    |
    */
    'sender' => env('YOURBULKSMS_SENDER', 'ABCDEF'),

    /*
    |--------------------------------------------------------------------------
    | Default Route
    |--------------------------------------------------------------------------
    |
    | The route ID used for sending messages. Typical values:
    | 1: Promotional, 2: Transactional, 3: CBIS Trans, 4: Uni Trans,
    | 5: Telspies Trans, 6: OTP.
    |
    */
    'route' => env('YOURBULKSMS_ROUTE', 2),

    /*
    |--------------------------------------------------------------------------
    | Default Country Code
    |--------------------------------------------------------------------------
    |
    | Default country code prefix for numbers. Use '0' or omit if numbers are
    | fully qualified.
    |
    */
    'country' => env('YOURBULKSMS_COUNTRY', 0),

    /*
    |--------------------------------------------------------------------------
    | Default DLT Entity/Template ID
    |--------------------------------------------------------------------------
    |
    | The Distributed Ledger Technology (DLT) template ID (primarily for India).
    |
    */
    'dlt_te_id' => env('YOURBULKSMS_DLT_TE_ID'),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | Timeout for HTTP connections in seconds.
    |
    */
    'timeout' => (float) env('YOURBULKSMS_TIMEOUT', 30.0),

    /*
    |--------------------------------------------------------------------------
    | Gateway Endpoints configuration
    |--------------------------------------------------------------------------
    |
    | The Base URL and specific endpoints for different actions.
    |
    */
    'base_url' => env('YOURBULKSMS_BASE_URL', 'http://login.yourbulksms.com/api'),
    'send_endpoint' => '/sendhttp.php',
    'international_endpoint' => '/global-smsapi.php',
    'balance_endpoint' => '/balance.php',
    'delivery_report_endpoint' => '/sendhttp-dlr.php',

    /*
    |--------------------------------------------------------------------------
    | Default Response Format
    |--------------------------------------------------------------------------
    |
    | Use 'json' for JSON responses, or 'text' for plain text codes.
    |
    */
    'default_response_format' => env('YOURBULKSMS_RESPONSE_FORMAT', 'json'),
];
