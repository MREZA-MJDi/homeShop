<?php

namespace App\Services\Storefront;

use App\Models\Coupon;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Support\Storefront\PaymentMethods;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(private readonly CartService $cart) {}

    public function place(array $data, ?int $userId): Order
    {
        $rawCart = $this->cart->raw();
        if (!$rawCart) {
            throw ValidationException::withMessages(['cart' => 'سبد خرید خالی است.']);
        }

        return DB::transaction(function () use ($data, $userId, $rawCart) {
            $products = Product::query()
                ->whereIn('id', collect($rawCart)->pluck('product_id')->unique())
                ->lockForUpdate()->get()->keyBy('id');

            $subtotal = 0;
            $lines = [];
            foreach ($rawCart as $line) {
                /** @var Product|null $product */
                $product = $products->get((int) $line['product_id']);
                $quantity = (int) ($line['quantity'] ?? 0);
                if (!$product || !$product->is_active || ($product->published_at && $product->published_at->isFuture())) {
                    throw ValidationException::withMessages(['cart' => 'یکی از محصولات سبد دیگر قابل سفارش نیست. سبد خرید را بازبینی کن.']);
                }
                $variant = collect($product->variants ?? [])->first(fn ($variant) => (string) data_get($variant, 'id') === (string) ($line['variant_id'] ?? ''));
                if (!empty($line['variant_id']) && !$variant) {
                    throw ValidationException::withMessages(['cart' => 'یکی از ویژگی‌های انتخاب‌شده دیگر برای این محصول موجود نیست.']);
                }
                $availableStock = (int) (data_get($variant, 'stock') ?? $product->stock);
                if ($quantity < 1 || $quantity > min($product->stock, $availableStock)) {
                    throw ValidationException::withMessages(['cart' => 'موجودی یکی از محصولات یا تنوع‌های آن تغییر کرده است. تعداد سبد خرید را بررسی کن.']);
                }

                $unitPrice = (int) (data_get($variant, 'price') ?? $product->price);
                $lineTotal = $unitPrice * $quantity;
                $subtotal += $lineTotal;
                $lines[] = ['product' => $product, 'line' => $line, 'variant' => $variant, 'quantity' => $quantity, 'unit_price' => $unitPrice, 'line_total' => $lineTotal];
            }

            $shipping = ShippingMethod::query()->active()->whereKey($data['shipping_method_id'])->lockForUpdate()->first();
            if (!$shipping) {
                throw ValidationException::withMessages(['shipping_method_id' => 'روش ارسال انتخاب‌شده معتبر نیست.']);
            }
            if ($shipping->price === null) {
                throw ValidationException::withMessages(['shipping_method_id' => 'تعرفه این روش ارسال هنوز توسط فروشگاه تنظیم نشده است.']);
            }

            $payment = PaymentMethods::findEnabled($data['payment_method']);
            if (!$payment) {
                throw ValidationException::withMessages(['payment_method' => 'روش پرداخت انتخاب‌شده فعال نیست.']);
            }

            $coupon = null;
            $discount = 0;
            $couponCode = session()->get($this->cart->sessionCouponKey());
            if ($couponCode) {
                $coupon = Coupon::query()->where('code', $couponCode)->lockForUpdate()->first();
                if (!$coupon || !$coupon->is_active || ($coupon->starts_at && $coupon->starts_at->isFuture()) || ($coupon->expires_at && $coupon->expires_at->isPast()) || ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit)) {
                    throw ValidationException::withMessages(['coupon_code' => 'کد تخفیف دیگر قابل استفاده نیست.']);
                }
                if ($subtotal < $coupon->minimum_order) {
                    throw ValidationException::withMessages(['coupon_code' => 'حداقل مبلغ لازم برای استفاده از کد تخفیف رعایت نشده است.']);
                }
                $discount = $coupon->type === 'percent'
                    ? (int) floor($subtotal * ($coupon->value / 100))
                    : (int) $coupon->value;
                if ($coupon->maximum_discount !== null) {
                    $discount = min($discount, $coupon->maximum_discount);
                }
                $discount = min(max(0, $discount), $subtotal);
            }

            $address = $this->resolveAddress($data, $userId);
            $total = max(0, $subtotal - $discount) + (int) $shipping->price;
            $order = Order::query()->create([
                'number' => $this->newOrderNumber(),
                'user_id' => $userId,
                'status' => Order::STATUS_PENDING,
                'payment_status' => 'unpaid',
                'payment_method' => $payment['key'],
                'payment_instructions' => $payment['key'] === 'manual_transfer' ? ($payment['description'] ?? null) : null,
                'shipping_method_id' => $shipping->id,
                'shipping_method_name' => $shipping->name,
                'shipping_cost' => $shipping->price,
                'subtotal' => $subtotal,
                'discount_total' => $discount,
                'total' => $total,
                'coupon_code' => $coupon?->code,
                'recipient_name' => $address['recipient_name'],
                'phone' => $address['phone'],
                'province' => $address['province'],
                'city' => $address['city'],
                'address' => $address['address'],
                'postal_code' => $address['postal_code'],
                'unit' => $address['unit'] ?? null,
                'customer_note' => $data['customer_note'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($lines as $item) {
                /** @var Product $product */
                $product = $item['product'];
                $variant = $item['variant'];
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_slug' => $product->slug,
                    'product_sku' => $product->sku,
                    'product_image' => $product->image_path,
                    'variant_id' => $item['line']['variant_id'] ?? null,
                    'variant_label' => data_get($variant, 'label', $item['line']['variant_label'] ?? null),
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);
                $variants = $product->variants ?? [];
                if ($variant && array_key_exists('stock', $variant)) {
                    foreach ($variants as &$storedVariant) {
                        if ((string) data_get($storedVariant, 'id') === (string) data_get($variant, 'id')) {
                            $storedVariant['stock'] = max(0, (int) $storedVariant['stock'] - $item['quantity']);
                            break;
                        }
                    }
                    unset($storedVariant);
                }
                $product->stock = max(0, $product->stock - $item['quantity']);
                $product->variants = $variants;
                $product->save();
            }

            if ($coupon) {
                $coupon->increment('used_count');
            }

            return $order->load('items');
        }, attempts: 3);
    }

    private function resolveAddress(array $data, ?int $userId): array
    {
        if (!empty($data['address_id'])) {
            if (!$userId) {
                throw ValidationException::withMessages(['address_id' => 'برای استفاده از نشانی ذخیره‌شده باید وارد حساب کاربری شوی.']);
            }
            $address = CustomerAddress::query()->where('user_id', $userId)->find($data['address_id']);
            if (!$address) {
                throw ValidationException::withMessages(['address_id' => 'نشانی انتخاب‌شده پیدا نشد.']);
            }

            return $address->only(['recipient_name', 'phone', 'province', 'city', 'address', 'postal_code', 'unit']);
        }

        return [
            'recipient_name' => $data['recipient_name'],
            'phone' => $data['phone'],
            'province' => $data['province'],
            'city' => $data['city'],
            'address' => $data['address'],
            'postal_code' => $data['postal_code'],
            'unit' => $data['unit'] ?? null,
        ];
    }

    private function newOrderNumber(): string
    {
        do {
            $number = 'RZ-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }
}
