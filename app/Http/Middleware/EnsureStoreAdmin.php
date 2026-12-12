<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class EnsureStoreAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user && $user->hasVerifiedEmail(), 403);
        $email = mb_strtolower(trim((string) $user->email));
        $allowedEmails = config('storefront_admin.emails', []);
        abort_unless($email !== '' && in_array($email, $allowedEmails, true), 403);
        return $next($request);
    }
}
