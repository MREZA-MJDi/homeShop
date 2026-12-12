<?php
namespace App\Http\Controllers\Admin\Concerns;
trait AuthorizesStoreAdmin
{
    protected function authorizeStoreAdmin(): void
    {
        $user = auth()->user();
        abort_unless($user, 403);
        $email = mb_strtolower(trim((string) $user->email));
        $allowed = config('storefront_admin.emails', []);
        abort_unless($email !== '' && in_array($email, $allowed, true), 403);
    }
}
