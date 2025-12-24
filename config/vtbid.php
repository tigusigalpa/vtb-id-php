<?php

return [
    'client_id' => env('VTBID_CLIENT_ID'),
    
    'client_secret' => env('VTBID_CLIENT_SECRET'),
    
    'redirect_uri' => env('VTBID_REDIRECT_URI'),
    
    'base_url' => env('VTBID_BASE_URL', 'https://id.vtb.ru'),
    
    'user_data_url' => env('VTBID_USER_DATA_URL', 'https://gost-id.vtb.ru'),
    
    'scope' => env('VTBID_SCOPE', 'openid name surname patronymic gender mainMobilePhone email'),
    
    'response_type' => env('VTBID_RESPONSE_TYPE', 'code'),
    
    'routes' => [
        'enabled' => env('VTBID_ROUTES_ENABLED', true),
        'prefix' => env('VTBID_ROUTES_PREFIX', 'auth/vtb'),
        'middleware' => ['web'],
    ],
];
