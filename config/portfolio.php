<?php

$rawLockMode = env('PORTFOLIO_LOCK_MODE');
$appEnv = strtolower(trim((string) env('APP_ENV', 'production')));
$defaultLocked = ! in_array($appEnv, ['local', 'testing'], true);

$locked = ($rawLockMode === null || (is_string($rawLockMode) && trim($rawLockMode) === ''))
    ? $defaultLocked
    : (filter_var($rawLockMode, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? $defaultLocked);

$rawDemoMode = env('PORTFOLIO_DEMO_MODE');
$demoRequested = ($rawDemoMode === null || (is_string($rawDemoMode) && trim($rawDemoMode) === ''))
    ? false
    : (filter_var($rawDemoMode, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false);

return [
    'locked' => $locked,

    // Fail-closed: mode demo hanya aktif ketika lock mode juga aktif.
    'demo' => $locked && $demoRequested,

    'allowed_paths' => [
        '/',
        '/up',
        '/robots.txt',
    ],

    'demo_routes' => [
        'GET' => [
            '#\A/login\z#',
            '#\A/laporan-saya\z#',
            '#\A/laporan/buat\z#',
            '#\A/laporan/[1-9][0-9]{0,5}\z#',
            '#\A/laporan/[1-9][0-9]{0,5}/bukti\z#',
        ],
        'HEAD' => [
            '#\A/login\z#',
            '#\A/laporan-saya\z#',
            '#\A/laporan/buat\z#',
            '#\A/laporan/[1-9][0-9]{0,5}\z#',
            '#\A/laporan/[1-9][0-9]{0,5}/bukti\z#',
        ],
        'POST' => [
            '#\A/login\z#',
            '#\A/logout\z#',
            '#\A/laporan\z#',
        ],
    ],

    'demo_limits' => [
        'max_custom_reports' => 2,
        'max_title_bytes' => 80,
        'max_location_bytes' => 80,
        'max_description_bytes' => 240,
        'ttl_minutes' => 30,
    ],
];