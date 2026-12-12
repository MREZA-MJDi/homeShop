<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin access
    |--------------------------------------------------------------------------
    | Comma-separated email allow-list. Keep this value in .env, never in code.
    */
    'emails' => array_values(array_filter(array_map(
        static fn (string $email): string => mb_strtolower(trim($email)),
        explode(',', (string) env('STORE_ADMIN_EMAILS', ''))
    ))),
];
