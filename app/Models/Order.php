<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_UNPAID = 'unpaid';
    public const PAYMENT_PAID = 'paid';
    public const PAYMENT_REFUNDED = 'refunded';

    protected $fillable = [
        'number', 'user_id', 'status', 'payment_status', 'payment_method', 'payment_instructions', 'shipping_method_id',
        'shipping_method_name', 'shipping_cost', 'subtotal', 'discount_total', 'total', 'coupon_code',
        'recipient_name', 'phone', 'province', 'city', 'address', 'postal_code', 'unit', 'customer_note',
        'tracking_code', 'placed_at',
    ];

    protected function casts(): array
    {
        return ['shipping_cost' => 'integer', 'subtotal' => 'integer', 'discount_total' => 'integer', 'total' => 'integer', 'placed_at' => 'datetime'];
    }

    public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); }
    public function shippingMethod(): BelongsTo { return $this->belongsTo(ShippingMethod::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'در انتظار بررسی',
            self::STATUS_PROCESSING => 'در حال پردازش',
            self::STATUS_SHIPPED => 'ارسال شده',
            self::STATUS_DELIVERED => 'تحویل شده',
            self::STATUS_CANCELLED => 'لغو شده',
            default => 'ثبت شده',
        };
    }
    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            self::PAYMENT_PAID => 'پرداخت‌شده',
            self::PAYMENT_REFUNDED => 'مستردشده',
            default => 'پرداخت‌نشده',
        };
    }

    public function getCreatedAtLabelAttribute(): string { return $this->created_at?->format('Y/m/d') ?? '—'; }
}
