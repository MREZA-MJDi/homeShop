<?php

namespace App\Http\Controllers\Admin\Concerns;

trait AuthorizesStoreAdmin
{
    protected function authorizeStoreAdmin(): void
    {
        abort_unless(auth()->check(), 403);

        $email = mb_strtolower((string) auth()->user()->email);
        $allowed = config('storefront_admin.emails', []);

        abort_unless($email !== '' && in_array($email, $allowed, true), 403);
    }
}
