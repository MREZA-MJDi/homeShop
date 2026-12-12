<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorePage extends Model
{
    protected $fillable = ['slug', 'title', 'excerpt', 'body_html', 'is_published'];
    protected function casts(): array { return ['is_published' => 'boolean']; }
}
