<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class Brand extends Model
{
    protected $fillable = ['name', 'slug', 'logo_path', 'description', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function products(): HasMany { return $this->hasMany(Product::class); }
    public function getLogoUrlAttribute(): ?string { return $this->logo_path ? Storage::disk('public')->url($this->logo_path) : null; }
    public function scopeActive(Builder $query): Builder { return $query->where('is_active', true); }
}
