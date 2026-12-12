<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerAddress extends Model
{
    protected $fillable = ['user_id', 'title', 'recipient_name', 'phone', 'province', 'city', 'address', 'postal_code', 'unit', 'is_default'];
    protected function casts(): array { return ['is_default' => 'boolean']; }
    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
}
