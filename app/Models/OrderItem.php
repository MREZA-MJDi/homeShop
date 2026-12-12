<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    public $timestamps = false;
    protected $fillable = ['order_id', 'product_id', 'product_name', 'product_slug', 'product_sku', 'product_image', 'variant_id', 'variant_label', 'quantity', 'unit_price', 'line_total'];
    protected function casts(): array { return ['quantity' => 'integer', 'unit_price' => 'integer', 'line_total' => 'integer']; }
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
}
