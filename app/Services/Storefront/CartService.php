<?php

namespace App\Services\Storefront;

use App\Models\Coupon;
use App\Models\Product;
use App\Support\Storefront\ProductPresenter;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const CART_KEY = 'avand_storefront_cart';
    private const COUPON_KEY = 'avand_storefront_coupon';

    public function __construct(private readonly ProductPresenter $presenter) {}

    public function raw(): array
    {
        return (array) session()->get(self::CART_KEY, []);
    }

    public function add(Product $product, int $quantity = 1, ?string $variantId = null): void
    {
        $this->assertPurchasable($product, $quantity);
        $variant = $this->resolveVariant($product, $variantId);
        $availableStock = min((int) $product->stock, (int) (data_get($variant, 'stock') ?? $product->stock));
        $key = $this->itemKey($product->id, $variantId);
        $cart = $this->raw();
        $nextQuantity = (int) ($cart[$key]['quantity'] ?? 0) + $quantity;

        if ($nextQuantity > $availableStock) {
            throw ValidationException::withMessages(['quantity' => 'تعداد درخواستی از موجودی کالا بیشتر است.']);
        }

        $cart[$key] = [
            'product_id' => $product->id,
            'variant_id' => $variantId,
            'variant_label' => data_get($variant, 'label'),
            'quantity' => $nextQuantity,
        ];

        session()->put(self::CART_KEY, $cart);
    }

    public function update(string $itemId, int $quantity): void
    {
        $cart = $this->raw();
        if (!isset($cart[$itemId])) {
            abort(404, 'ردیف سبد خرید پیدا نشد.');
        }

        $product = Product::published()->findOrFail($cart[$itemId]['product_id']);
        $this->assertPurchasable($product, $quantity);
        $variant = $this->resolveVariant($product, $cart[$itemId]['variant_id'] ?? null);
        $availableStock = min((int) $product->stock, (int) data_get($variant, 'stock', $product->stock));
        if ($quantity > $availableStock) {
            throw ValidationException::withMessages(['quantity' => 'تعداد درخواستی از موجودی کالا بیشتر است.']);
        }

        $cart[$itemId]['quantity'] = $quantity;
        session()->put(self::CART_KEY, $cart);
    }

    public function remove(string $itemId): void
    {
        $cart = $this->raw();
        unset($cart[$itemId]);
        session()->put(self::CART_KEY, $cart);
        if (!$cart) {
            session()->forget(self::COUPON_KEY);
        }
    }

    public function items(): array
    {
        $raw = $this->raw();
        if (!$raw) {
            return [];
        }

        $products = Product::published()
            ->with(['category:id,name,slug,icon', 'brand:id,name,slug'])
            ->withAvg('approvedReviews as rating', 'rating')
            ->withCount('approvedReviews as reviews_count')
            ->whereIn('id', collect($raw)->pluck('product_id')->unique())
            ->get()->keyBy('id');

        $items = [];
        $validCart = [];

        foreach ($raw as $key => $line) {
            $product = $products->get((int) $line['product_id']);
            if (!$product || $product->stock < 1) {
                continue;
            }

            try {
                $variant = $this->resolveVariant($product, $line['variant_id'] ?? null);
            } catch (ValidationException) {
                continue;
            }
            $availableStock = min((int) $product->stock, (int) data_get($variant, 'stock', $product->stock));
            if ($availableStock < 1) {
                continue;
            }
            $quantity = max(1, min((int) $line['quantity'], $availableStock));
            $normalizedLine = array_merge($line, ['quantity' => $quantity, 'variant_label' => data_get($variant, 'label', $line['variant_label'] ?? null)]);
            $validCart[$key] = $normalizedLine;
            $unitPrice = (int) (data_get($variant, 'price') ?? $product->price);
            $items[] = [
                'id' => $key,
                'product_id' => $product->id,
                'product' => array_merge($this->presenter->card($product), ['variant_label' => $normalizedLine['variant_label'] ?? null]),
                'quantity' => $quantity,
                'variant_id' => $normalizedLine['variant_id'] ?? null,
                'variant_label' => $normalizedLine['variant_label'] ?? null,
                'unit_price' => $unitPrice,
                'line_total' => $unitPrice * $quantity,
            ];
        }

        if ($validCart !== $raw) {
            session()->put(self::CART_KEY, $validCart);
        }
        if (!$validCart) {
            session()->forget(self::COUPON_KEY);
        }

        return $items;
    }

    public function summary(): array
    {
        $items = $this->items();
        $subtotal = (int) collect($items)->sum('line_total');
        $coupon = $this->coupon();
        $discount = $coupon ? $this->calculateDiscount($coupon, $subtotal) : 0;

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping' => 0,
            'shipping_label' => 'در مرحله بعد محاسبه می‌شود',
            'total' => max(0, $subtotal - $discount),
            'coupon_code' => $coupon?->code,
        ];
    }

    public function applyCoupon(string $code): Coupon
    {
        $coupon = Coupon::query()->usable()->where('code', mb_strtoupper(trim($code)))->first();
        if (!$coupon) {
            throw ValidationException::withMessages(['coupon_code' => 'کد تخفیف معتبر نیست یا زمان استفاده از آن به پایان رسیده است.']);
        }

        $couponItems = $this->items();
        if (!$couponItems) {
            throw ValidationException::withMessages(['coupon_code' => 'سبد خرید خالی است.']);
        }
        $subtotal = (int) collect($couponItems)->sum('line_total');
        if ($subtotal < $coupon->minimum_order) {
            throw ValidationException::withMessages(['coupon_code' => 'مبلغ سبد خرید به حداقل مبلغ لازم برای این کد تخفیف نرسیده است.']);
        }

        session()->put(self::COUPON_KEY, $coupon->code);
        return $coupon;
    }

    public function coupon(): ?Coupon
    {
        $code = session()->get(self::COUPON_KEY);
        if (!$code) {
            return null;
        }

        $coupon = Coupon::query()->usable()->where('code', $code)->first();
        if (!$coupon) {
            session()->forget(self::COUPON_KEY);
        }

        return $coupon;
    }

    public function calculateDiscount(Coupon $coupon, int $subtotal): int
    {
        if ($subtotal < $coupon->minimum_order) {
            return 0;
        }

        $discount = $coupon->type === 'percent'
            ? (int) floor($subtotal * ($coupon->value / 100))
            : (int) $coupon->value;

        if ($coupon->maximum_discount !== null) {
            $discount = min($discount, $coupon->maximum_discount);
        }

        return max(0, min($discount, $subtotal));
    }

    public function count(): int
    {
        return (int) collect($this->raw())->sum('quantity');
    }

    public function clear(): void
    {
        session()->forget([self::CART_KEY, self::COUPON_KEY]);
    }

    public function sessionCartKey(): string { return self::CART_KEY; }
    public function sessionCouponKey(): string { return self::COUPON_KEY; }

    public function assertPurchasable(Product $product, int $quantity): void
    {
        if (!$product->is_active || ($product->published_at && $product->published_at->isFuture())) {
            throw ValidationException::withMessages(['product_id' => 'این محصول در حال حاضر قابل خرید نیست.']);
        }
        if ($quantity < 1 || $product->stock < 1) {
            throw ValidationException::withMessages(['quantity' => 'این محصول در حال حاضر موجود نیست.']);
        }
    }

    private function resolveVariant(Product $product, ?string $variantId): ?array
    {
        if (!$variantId) {
            return null;
        }

        $variant = collect($product->variants ?? [])->first(fn ($item) => (string) data_get($item, 'id') === (string) $variantId);
        if (!$variant) {
            throw ValidationException::withMessages(['variant_id' => 'ویژگی انتخاب‌شده برای این محصول معتبر نیست.']);
        }

        return $variant;
    }

    private function itemKey(int $productId, ?string $variantId): string
    {
        return $productId.':'.($variantId ?: 'default');
    }
}
