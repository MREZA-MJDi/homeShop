<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);
        $this->admin = User::factory()->create(['email' => 'owner@rezhome.test']);
        $this->actingAs($this->admin);
    }

    public function test_cancelling_unshipped_order_restores_stock_and_coupon_usage_once(): void
    {
        $product = Product::query()->create([
            'name' => 'سرویس قابلمه',
            'slug' => 'pot-set',
            'price' => 1000000,
            'stock' => 3,
            'is_active' => true,
        ]);
        $coupon = Coupon::query()->create([
            'code' => 'SPRING',
            'type' => 'fixed',
            'value' => 100000,
            'minimum_order' => 0,
            'used_count' => 1,
            'is_active' => true,
        ]);
        $order = $this->makeOrder($product, $coupon);

        $payload = ['status' => Order::STATUS_CANCELLED, 'payment_status' => Order::PAYMENT_UNPAID, 'tracking_code' => null];
        $this->patch(route('admin.orders.update', $order), $payload)->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 5]);
        $this->assertDatabaseHas('coupons', ['id' => $coupon->id, 'used_count' => 0]);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => Order::STATUS_CANCELLED]);

        $this->patch(route('admin.orders.update', $order), $payload)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 5]);
        $this->assertDatabaseHas('coupons', ['id' => $coupon->id, 'used_count' => 0]);
    }

    public function test_admin_can_record_manual_payment_confirmation_without_gateway(): void
    {
        $order = $this->makeOrder();

        $this->patch(route('admin.orders.update', $order), [
            'status' => Order::STATUS_PROCESSING,
            'payment_status' => Order::PAYMENT_PAID,
            'tracking_code' => null,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_PROCESSING,
            'payment_status' => Order::PAYMENT_PAID,
        ]);
    }

    public function test_shipped_order_cannot_be_cancelled_through_standard_order_flow(): void
    {
        $order = $this->makeOrder();
        $order->update(['status' => Order::STATUS_SHIPPED]);

        $this->patch(route('admin.orders.update', $order), [
            'status' => Order::STATUS_CANCELLED,
            'payment_status' => Order::PAYMENT_UNPAID,
            'tracking_code' => 'TRACK-001',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => Order::STATUS_SHIPPED]);
    }

    private function makeOrder(?Product $product = null, ?Coupon $coupon = null): Order
    {
        $order = Order::query()->create([
            'number' => 'RZ-'.fake()->unique()->numerify('######'),
            'status' => Order::STATUS_PENDING,
            'payment_status' => Order::PAYMENT_UNPAID,
            'payment_method' => 'cod',
            'shipping_method_name' => 'ارسال سراسری',
            'shipping_cost' => 0,
            'subtotal' => 1000000,
            'discount_total' => $coupon ? 100000 : 0,
            'total' => $coupon ? 900000 : 1000000,
            'coupon_code' => $coupon?->code,
            'recipient_name' => 'مشتری آزمایشی',
            'phone' => '09120000000',
            'province' => 'تهران',
            'city' => 'تهران',
            'address' => 'نشانی آزمایشی',
            'postal_code' => '1234567890',
        ]);

        if ($product) {
            OrderItem::query()->create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => 2,
                'unit_price' => 1000000,
                'line_total' => 2000000,
            ]);
        }

        return $order;
    }

    public function test_cancellation_restores_selected_variant_stock(): void
    {
        $product = Product::query()->create([
            'name' => 'لیوان تنوع‌دار',
            'slug' => 'variant-cup',
            'price' => 100000,
            'stock' => 1,
            'variants' => [['id' => 'green', 'label' => 'سبز', 'stock' => 0]],
            'is_active' => true,
        ]);
        $order = $this->makeOrder($product);
        $order->items()->firstOrFail()->update(['quantity' => 1, 'variant_id' => 'green']);

        $this->patch(route('admin.orders.update', $order), [
            'status' => Order::STATUS_CANCELLED,
            'payment_status' => Order::PAYMENT_UNPAID,
            'tracking_code' => null,
        ])->assertSessionHasNoErrors();

        $fresh = $product->fresh();
        $this->assertSame(2, $fresh->stock);
        $this->assertSame(1, $fresh->variants[0]['stock']);
    }

}
