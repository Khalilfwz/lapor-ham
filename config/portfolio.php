<?php

$rawLockMode = env('PORTFOLIO_LOCK_MODE');
$defaultLocked = strtolower(trim((string) env('APP_ENV', 'production'))) === 'production';

return [
    'locked' => ($rawLockMode === null || (is_string($rawLockMode) && trim($rawLockMode) === ''))
        ? $defaultLocked
        : (filter_var($rawLockMode, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? $defaultLocked),

    'allowed_paths' => [
        '/',
        '/up',
        '/robots.txt',
    ],
];