<?php

namespace Tests\Feature;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\StoreSetting;
use App\Services\Storefront\CartService;
use App\Services\Storefront\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CheckoutVariantInventoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'storefront.payment_methods' => [
                ['key' => 'cod', 'name' => 'پرداخت هنگام تحویل', 'enabled' => true],
            ],
        ]);
    }

    public function test_variant_stock_limits_cart_quantity(): void
    {
        $product = $this->product();

        try {
            app(CartService::class)->add($product, 2, 'small');
            $this->fail('A quantity above the selected variant stock should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('quantity', $exception->errors());
        }
    }

    public function test_checkout_uses_variant_price_and_reserves_both_variant_and_total_stock(): void
    {
        $product = $this->product();
        $shipping = ShippingMethod::query()->create([
            'name' => 'ارسال تست',
            'description' => 'روش آزمایشی',
            'price' => 50000,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $cart = app(CartService::class);
        $cart->add($product, 2, 'large');

        $order = app(CheckoutService::class)->place([
            'shipping_method_id' => $shipping->id,
            'payment_method' => 'cod',
            'recipient_name' => 'مشتری تست',
            'phone' => '09120000000',
            'province' => 'تهران',
            'city' => 'تهران',
            'address' => 'نشانی تست',
            'postal_code' => '1234567890',
        ], null);

        $item = OrderItem::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame(150000, $item->unit_price);
        $this->assertSame(300000, $item->line_total);
        $this->assertSame(350000, $order->total);

        $fresh = $product->fresh();
        $this->assertSame(3, $fresh->stock);
        $this->assertSame(2, $fresh->variants[1]['stock']);
    }

    public function test_cart_items_persist_stock_normalized_quantity(): void
    {
        $product = $this->product(['stock' => 2, 'variants' => []]);
        $cart = app(CartService::class);
        $cart->add($product, 1);

        $raw = session()->get($cart->sessionCartKey());
        $key = array_key_first($raw);
        $raw[$key]['quantity'] = 7;
        session()->put($cart->sessionCartKey(), $raw);

        $items = $cart->items();

        $this->assertSame(2, $items[0]['quantity']);
        $this->assertSame(2, session()->get($cart->sessionCartKey())[$key]['quantity']);
    }

    private function product(array $overrides = []): Product
    {
        return Product::query()->create(array_merge([
            'name' => 'قابلمه تنوع‌دار',
            'slug' => 'variant-pot',
            'price' => 100000,
            'stock' => 5,
            'is_active' => true,
            'variants' => [
                ['id' => 'small', 'label' => 'کوچک', 'stock' => 1, 'price' => 110000],
                ['id' => 'large', 'label' => 'بزرگ', 'stock' => 4, 'price' => 150000],
            ],
        ], $overrides));
    }

    public function test_manual_transfer_instructions_are_snapshotted_on_order(): void
    {
        config(['storefront.payment_methods' => [
            ['key' => 'cod', 'name' => 'پرداخت هنگام تحویل', 'enabled' => false],
            ['key' => 'manual_transfer', 'name' => 'واریز بانکی', 'enabled' => false],
        ]]);
        StoreSetting::put('payment_manual_transfer_enabled', '1');
        StoreSetting::put('payment_manual_transfer_instructions', 'شبا: IR000000000000000000000000');

        $product = $this->product(['variants' => []]);
        $shipping = ShippingMethod::query()->create([
            'name' => 'ارسال تست',
            'description' => 'روش آزمایشی',
            'price' => 0,
            'is_active' => true,
            'sort_order' => 1,
        ]);
        app(CartService::class)->add($product, 1);

        $order = app(CheckoutService::class)->place([
            'shipping_method_id' => $shipping->id,
            'payment_method' => 'manual_transfer',
            'recipient_name' => 'مشتری تست',
            'phone' => '09120000000',
            'province' => 'تهران',
            'city' => 'تهران',
            'address' => 'نشانی تست',
            'postal_code' => '1234567890',
        ], null);

        $this->assertSame('شبا: IR000000000000000000000000', $order->payment_instructions);
    }

}
