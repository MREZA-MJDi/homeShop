<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class StoreSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function value(string $key, mixed $default = null): mixed
    {
        return Cache::remember('store_setting.'.$key, now()->addMinutes(5), fn () => static::query()->where('key', $key)->value('value') ?? $default);
    }

    public static function put(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => is_scalar($value) ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE)]);
        Cache::forget('store_setting.'.$key);
    }
}
