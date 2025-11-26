<?php

return [
    'base_url' => env('CAMARATECH_AI_BASE_URL', 'https://api.camaratech.ai'),
    'api_key' => env('CAMARATECH_AI_API_KEY'),
    'unit_token' => env('CAMARATECH_AI_UNIT_TOKEN'),
    'client_domain' => env('CAMARATECH_AI_CLIENT_DOMAIN'),
    'timeout' => env('CAMARATECH_AI_TIMEOUT', 30),
];

