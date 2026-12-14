<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'brand_id', 'name', 'slug', 'sku', 'short_description', 'description_html', 'seo_title', 'seo_description',
        'image_path', 'gallery', 'highlights', 'variants', 'specifications', 'price',
        'compare_at_price', 'stock', 'is_featured', 'is_active', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array', 'highlights' => 'array', 'variants' => 'array', 'specifications' => 'array',
            'price' => 'integer', 'compare_at_price' => 'integer', 'stock' => 'integer',
            'is_featured' => 'boolean', 'is_active' => 'boolean', 'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function brand(): BelongsTo { return $this->belongsTo(Brand::class); }
    public function reviews(): HasMany { return $this->hasMany(ProductReview::class); }
    public function approvedReviews(): HasMany { return $this->reviews()->where('is_approved', true); }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true)->where(function (Builder $q) {
            $q->whereNull('published_at')->orWhere('published_at', '<=', now());
        });
    }

    public function scopeAvailable(Builder $query): Builder { return $query->where('stock', '>', 0); }
}
