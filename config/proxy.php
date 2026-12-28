<?php

use Illuminate\Http\Request;

$rawProxies = trim((string) env('TRUSTED_PROXIES', ''));

if ($rawProxies === '') {
    $proxies = null;
} elseif ($rawProxies === '*') {
    $proxies = '*';
} else {
    $parsedProxies = array_values(array_filter(
        array_map('trim', explode(',', $rawProxies)),
        static fn (string $proxy): bool => $proxy !== ''
    ));

    $proxies = $parsedProxies !== [] ? $parsedProxies : null;
}

return [

    /*
    |--------------------------------------------------------------------------
    | Trusted Reverse Proxies
    |--------------------------------------------------------------------------
    |
    | Kosong / whitespace bernilai null (fail-closed: tidak mempercayai proxy
    | mana pun). Isi dengan '*' atau daftar IP/CIDR dipisah koma.
    |
    */

    'proxies' => $proxies,

    /*
    |--------------------------------------------------------------------------
    | Trusted Forwarded Headers
    |--------------------------------------------------------------------------
    |
    | HEADER_X_FORWARDED_HOST sengaja tidak disertakan untuk mencegah
    | manipulasi header Host dari reverse proxy yang tidak tepercaya.
    |
    */

    'headers' => Request::HEADER_X_FORWARDED_FOR
        | Request::HEADER_X_FORWARDED_PROTO
        | Request::HEADER_X_FORWARDED_PORT,

];