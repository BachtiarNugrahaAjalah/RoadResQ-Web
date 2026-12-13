<?php

return [
    'region' => [
        'province_name' => env('APP_REGION_NAME', 'Provinsi Lampung'),
        'province_code' => env('APP_REGION_CODE', '18'),
        'default_lat' => (float) env('LAMPUNG_DEFAULT_LAT', -5.4292),
        'default_lng' => (float) env('LAMPUNG_DEFAULT_LNG', 105.2610),
        'default_zoom' => 11,
        'user_location_zoom' => 16,
    ],

    'nominatim' => [
        'base_url' => rtrim((string) env('NOMINATIM_BASE_URL', 'https://nominatim.openstreetmap.org'), '/'),
        'user_agent' => (string) env('NOMINATIM_USER_AGENT', 'RoadResQWeb-Lampung/1.3 (noreply@roadresq.lampung.local)'),
        'timeout' => (int) env('NOMINATIM_TIMEOUT', 8),
    ],

    'photos' => [
        'min_initial' => 1,
        'max_initial' => 15,
        'min_completion' => 1,
        'max_completion' => 15,
        'max_size_kb' => 1024, // 1 MB
        'allowed_mimes' => ['image/jpeg', 'image/webp'],
    ],
];
