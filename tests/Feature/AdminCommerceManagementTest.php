<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\ShippingMethod;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCommerceManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);
        $this->actingAs(User::factory()->create(['email' => 'owner@rezhome.test']));
    }

    public function test_admin_can_manage_coupon_rules(): void
    {
        $this->get(route('admin.coupons.index'))->assertOk();
        $this->post(route('admin.coupons.store'), [
            'code' => 'rezhome20',
            'type' => 'percent',
            'value' => 20,
            'minimum_order' => 500000,
            'maximum_discount' => 300000,
            'usage_limit' => 50,
            'is_active' => '1',
        ])->assertRedirect(route('admin.coupons.index'));

        $this->assertDatabaseHas('coupons', [
            'code' => 'REZHOME20',
            'type' => 'percent',
            'value' => 20,
            'is_active' => true,
        ]);
    }

    public function test_coupon_percentage_cannot_exceed_one_hundred(): void
    {
        $this->from(route('admin.coupons.create'))->post(route('admin.coupons.store'), [
            'code' => 'INVALID150',
            'type' => 'percent',
            'value' => 150,
            'minimum_order' => 0,
            'is_active' => '1',
        ])->assertSessionHasErrors('value');
    }

    public function test_admin_can_manage_shipping_tariffs(): void
    {
        $this->get(route('admin.shipping.index'))->assertOk();
        $this->post(route('admin.shipping.store'), [
            'name' => 'پست پیشتاز',
            'description' => 'تحویل ۲ تا ۴ روز کاری',
            'price' => 85000,
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.shipping.index'));

        $this->assertDatabaseHas('shipping_methods', [
            'name' => 'پست پیشتاز',
            'price' => 85000,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_seo_indexing_and_publish_sitemap(): void
    {
        $this->get(route('admin.settings.edit'))->assertOk();
        $this->put(route('admin.settings.update'), [
            'seo_title' => 'رزهوم | فروشگاه خانه',
            'seo_description' => 'انتخاب‌های کاربردی برای خانه و آشپزخانه.',
            'seo_index_enabled' => '1',
        ])->assertRedirect();

        $this->assertSame('1', StoreSetting::value('seo_index_enabled'));
        $this->get(route('storefront.robots'))->assertOk()->assertSee('Allow: /');
        $this->get(route('storefront.sitemap'))->assertOk()->assertSee('urlset');
    }

    public function test_robots_and_sitemap_default_to_noindex(): void
    {
        $this->get(route('storefront.robots'))->assertOk()->assertSee('Disallow: /');
        $this->get(route('storefront.sitemap'))->assertNotFound();
    }

    public function test_used_coupon_is_disabled_instead_of_deleted(): void
    {
        $coupon = Coupon::query()->create([
            'code' => 'USED',
            'type' => 'fixed',
            'value' => 10000,
            'minimum_order' => 0,
            'used_count' => 2,
            'is_active' => true,
        ]);

        $this->delete(route('admin.coupons.destroy', $coupon))->assertRedirect();
        $this->assertDatabaseHas('coupons', ['id' => $coupon->id, 'is_active' => false]);
    }
}
