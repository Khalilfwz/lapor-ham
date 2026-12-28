<?php

$rawLockMode = env('PORTFOLIO_LOCK_MODE');
$appEnv = strtolower(trim((string) env('APP_ENV', 'production')));
$defaultLocked = ! in_array($appEnv, ['local', 'testing'], true);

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