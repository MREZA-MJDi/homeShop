<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class BlogPost extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'body_html', 'seo_title', 'seo_description', 'cover_path', 'published_at', 'is_published'];
    protected function casts(): array { return ['published_at' => 'datetime', 'is_published' => 'boolean']; }
    public function scopePublished(Builder $query): Builder { return $query->where('is_published', true)->whereNotNull('published_at')->where('published_at', '<=', now()); }
    public function getPublishedAtLabelAttribute(): string { return $this->published_at?->format('Y/m/d') ?? ''; }
}
