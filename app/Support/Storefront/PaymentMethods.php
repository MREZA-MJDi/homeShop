<?php

namespace App\Support\Storefront;

use App\Models\StoreSetting;
use Illuminate\Support\Collection;

class PaymentMethods
{
    public static function all(): Collection
    {
        return collect(config('storefront.payment_methods', []))
            ->map(function (array $method): array {
                $key = (string) ($method['key'] ?? '');
                $default = ($method['enabled'] ?? false) ? '1' : '0';
                $method['enabled'] = StoreSetting::value('payment_'.$key.'_enabled', $default) === '1';

                if ($key === 'manual_transfer') {
                    $method['description'] = StoreSetting::value('payment_manual_transfer_instructions', $method['description'] ?? '');
                }

                return $method;
            });
    }

    public static function enabled(): Collection
    {
        return static::all()->filter(fn (array $method) => $method['enabled'])->values();
    }

    public static function findEnabled(string $key): ?array
    {
        return static::enabled()->firstWhere('key', $key);
    }
}
