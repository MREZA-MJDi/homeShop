<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\ShippingMethod;
use App\Models\StorefrontSection;
use App\Models\StoreSetting;
use App\Models\User;
use App\Support\Storefront\PaymentMethods;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AdminCommerceManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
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

    public function test_admin_can_enable_manual_transfer_without_online_gateway(): void
    {
        $this->put(route('admin.settings.update'), [
            'seo_title' => 'رزهوم',
            'seo_description' => 'فروشگاه لوازم خانه',
            'cod_enabled' => '0',
            'manual_transfer_enabled' => '1',
            'manual_transfer_instructions' => 'شماره شبا: IR000000000000000000000000',
        ])->assertRedirect();

        $methods = PaymentMethods::enabled()->keyBy('key');
        $this->assertFalse($methods->has('cod'));
        $this->assertTrue($methods->has('manual_transfer'));
        $this->assertSame('شماره شبا: IR000000000000000000000000', $methods->get('manual_transfer')['description']);
    }

    public function test_store_contact_details_are_visible_on_contact_page_and_footer(): void
    {
        $this->put(route('admin.settings.update'), [
            'seo_title' => 'رزهوم',
            'seo_description' => 'فروشگاه لوازم خانه',
            'contact_phone' => '02112345678',
            'contact_email' => 'hello@rezhome.test',
            'contact_address' => 'تهران، خیابان نمونه',
            'contact_hours' => 'شنبه تا پنجشنبه ۹ تا ۱۸',
        ])->assertRedirect();

        $this->get(route('storefront.contact'))
            ->assertOk()
            ->assertSee('02112345678')
            ->assertSee('hello@rezhome.test')
            ->assertSee('شنبه تا پنجشنبه ۹ تا ۱۸');

        $this->get(route('storefront.home'))
            ->assertOk()
            ->assertSee('02112345678')
            ->assertSee('hello@rezhome.test');
    }

    public function test_homepage_hero_uses_admin_managed_section_content(): void
    {
        StorefrontSection::query()->create([
            'section_key' => 'hero',
            'eyebrow' => 'خانه با نگاه تازه',
            'title' => 'انتخابی برای هر روز',
            'description' => 'متن معرفی سفارشی فروشگاه',
            'content' => ['headline_emphasis' => 'جزئیات ماندگار', 'primary_label' => 'دیدن مجموعه'],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->get(route('storefront.home'))
            ->assertOk()
            ->assertSee('خانه با نگاه تازه')
            ->assertSee('خانه‌ای دلنشین‌تر')
            ->assertDontSee('انتخابی برای هر روز')
            ->assertDontSee('جزئیات ماندگار')
            ->assertSee('دیدن مجموعه');
    }
    public function test_sitemap_includes_published_products_categories_articles_and_pages(): void
    {
        \App\Models\StoreSetting::put('seo_index_enabled', '1');
        $product = \App\Models\Product::query()->create([
            'name' => 'محصول نقشه',
            'slug' => 'sitemap-product',
            'price' => 100000,
            'stock' => 4,
            'is_active' => true,
            'published_at' => now(),
        ]);
        $category = \App\Models\Category::query()->create([
            'name' => 'دسته نقشه',
            'slug' => 'sitemap-category',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        $article = \App\Models\BlogPost::query()->create([
            'title' => 'مقاله نقشه',
            'slug' => 'sitemap-article',
            'body_html' => '<p>متن</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);
        $page = \App\Models\StorePage::query()->create([
            'title' => 'صفحه نقشه',
            'slug' => 'sitemap-page',
            'body_html' => '<p>متن</p>',
            'is_published' => true,
        ]);

        $response = $this->get(route('storefront.sitemap'))->assertOk();
        $response->assertSee(route('storefront.products.show', $product->slug));
        $response->assertSee(route('storefront.categories.show', $category->slug));
        $response->assertSee(route('storefront.blog.show', $article->slug));
        $response->assertSee(route('storefront.pages.show', $page->slug));
    }

    public function test_admin_can_create_real_customer_testimonial(): void
    {
        $this->get(route('admin.testimonials.index'))->assertOk();
        $this->post(route('admin.testimonials.store'), [
            'customer_name' => 'مشتری واقعی',
            'customer_label' => 'سفارش ظروف پذیرایی',
            'body' => 'سفارش به‌موقع رسید و بسته‌بندی مناسب بود.',
            'rating' => 5,
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseHas('storefront_testimonials', [
            'customer_name' => 'مشتری واقعی',
            'is_demo' => false,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_upload_and_publish_homepage_hero_image(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $section = StorefrontSection::query()->create([
            'section_key' => 'hero',
            'eyebrow' => 'خانه',
            'title' => 'انتخاب',
            'description' => 'توضیح',
            'content' => [],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->patch(route('admin.marketing.sections.update', $section), [
            'eyebrow' => 'خانه با نگاه تازه',
            'title' => 'انتخاب‌های سنجیده',
            'description' => 'تصویر و متن مدیریت‌پذیر',
            'headline_emphasis' => 'برای زندگی روزمره',
            'primary_label' => 'دیدن محصولات',
            'secondary_label' => 'دسته‌ها',
            'sort_order' => 1,
            'is_active' => '1',
            'image' => \Illuminate\Http\UploadedFile::fake()->image('hero.jpg'),
        ])->assertRedirect();

        $section->refresh();
        $this->assertNotEmpty(data_get($section->content, 'image'));
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists(data_get($section->content, 'image'));
        $this->get(route('storefront.home'))
            ->assertOk()
            ->assertSee('خانه‌ای دلنشین‌تر')
            ->assertDontSee('برای زندگی روزمره')
            ->assertDontSee('hero-kitchen-');
    }

}
