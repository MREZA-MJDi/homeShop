<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'minimum_order', 'maximum_discount', 'usage_limit', 'used_count', 'starts_at', 'expires_at', 'is_active'];
    protected function casts(): array
    {
        return ['value' => 'integer', 'minimum_order' => 'integer', 'maximum_discount' => 'integer', 'usage_limit' => 'integer', 'used_count' => 'integer', 'starts_at' => 'datetime', 'expires_at' => 'datetime', 'is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(function (self $coupon): void {
            $coupon->code = mb_strtoupper(trim($coupon->code));
        });
    }

    public function scopeUsable(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->where(fn (Builder $q) => $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit'));
    }
}
