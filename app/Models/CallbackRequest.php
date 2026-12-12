<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CallbackRequest extends Model
{
    protected $fillable = ['name', 'phone', 'note', 'status', 'contacted_at'];

    protected function casts(): array
    {
        return ['contacted_at' => 'datetime'];
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', ['new', 'in_progress']);
    }
}
