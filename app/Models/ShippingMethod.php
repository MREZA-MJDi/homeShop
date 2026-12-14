<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingMethod extends Model
{
    protected $fillable = ['name', 'description', 'price', 'is_active', 'sort_order'];
    protected function casts(): array { return ['price' => 'integer', 'is_active' => 'boolean', 'sort_order' => 'integer']; }
    public function orders(): HasMany { return $this->hasMany(Order::class); }
    public function scopeActive(Builder $query): Builder { return $query->where('is_active', true)->orderBy('sort_order'); }
    public function getPriceLabelAttribute(): string
    {
        if ($this->price === null) {
            return 'تعرفه در حال تنظیم';
        }
        return $this->price > 0 ? number_format($this->price).' تومان' : 'رایگان';
    }
}
