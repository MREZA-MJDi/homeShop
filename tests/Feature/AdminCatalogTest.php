<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\StorePage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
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

    public function test_admin_can_open_each_management_area(): void
    {
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.products.index'))->assertOk();
        $this->get(route('admin.categories.index'))->assertOk();
        $this->get(route('admin.brands.index'))->assertOk();
        $this->get(route('admin.orders.index'))->assertOk();
        $this->get(route('admin.customers.index'))->assertOk();
        $this->get(route('admin.blog.index'))->assertOk();
        $this->get(route('admin.pages.index'))->assertOk();
        $this->get(route('admin.marketing.sections.index'))->assertOk();
        $this->get(route('admin.callbacks.index'))->assertOk();
    }

    public function test_admin_can_create_product_with_category_and_brand(): void
    {
        $category = Category::query()->create([
            'name' => 'آشپزخانه',
            'slug' => 'kitchen',
            'icon' => 'kitchen',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $brand = Brand::query()->create([
            'name' => 'Brand One',
            'slug' => 'brand-one',
            'is_active' => true,
        ]);

        $response = $this->post(route('admin.products.store'), [
            'name' => 'کتری برقی',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'price' => 250000,
            'stock' => 4,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'کتری برقی',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'price' => 250000,
            'stock' => 4,
            'is_active' => true,
        ]);
    }

    public function test_admin_blog_edit_route_binds_post_model(): void
    {
        $post = BlogPost::query()->create([
            'title' => 'راهنمای خرید',
            'slug' => 'buying-guide',
            'body_html' => '<p>متن مقاله</p>',
            'is_published' => false,
        ]);

        $this->get(route('admin.blog.edit', $post))->assertOk();
    }

    public function test_published_custom_page_is_public_but_unpublished_page_is_hidden(): void
    {
        $published = StorePage::query()->create([
            'slug' => 'warranty-guide',
            'title' => 'راهنمای ضمانت',
            'body_html' => '<p>اطلاعات ضمانت</p>',
            'is_published' => true,
        ]);
        $draft = StorePage::query()->create([
            'slug' => 'internal-draft',
            'title' => 'پیش‌نویس داخلی',
            'body_html' => '<p>محتوای داخلی</p>',
            'is_published' => false,
        ]);

        $this->get(route('storefront.pages.show', $published->slug))
            ->assertOk()
            ->assertSee('راهنمای ضمانت');

        $this->get(route('storefront.pages.show', $draft->slug))->assertNotFound();
    }

    public function test_admin_can_create_product_with_gallery_variants_and_specifications(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $response = $this->post(route('admin.products.store'), [
            'name' => 'سرویس پذیرایی',
            'price' => 850000,
            'stock' => 6,
            'is_active' => '1',
            'highlights_text' => "ساخت مقاوم\nقابل شست‌وشو",
            'variants_json' => '[{"id":"cream","label":"کرم"},{"id":"olive","label":"زیتونی"}]',
            'specifications_json' => '[{"label":"جنس","value":"سرامیک"}]',
            'gallery_images' => [
                \Illuminate\Http\UploadedFile::fake()->image('front.jpg'),
                \Illuminate\Http\UploadedFile::fake()->image('detail.jpg'),
            ],
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $product = Product::query()->where('name', 'سرویس پذیرایی')->firstOrFail();

        $this->assertCount(2, $product->gallery);
        $this->assertCount(2, $product->variants);
        $this->assertSame('سرامیک', $product->specifications[0]['value']);
        $this->assertCount(2, $product->highlights);
        foreach ($product->gallery as $image) {
            \Illuminate\Support\Facades\Storage::disk('public')->assertExists($image);
        }
    }

    public function test_product_editor_includes_media_and_variant_controls(): void
    {
        $this->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('gallery_images[]')
            ->assertSee('variants_json')
            ->assertSee('specifications_json');
    }


    public function test_admin_can_upload_category_and_brand_images(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $this->post(route('admin.categories.store'), [
            'name' => 'دکور خانه',
            'slug' => 'home-decor',
            'sort_order' => 3,
            'is_active' => '1',
            'image' => \Illuminate\Http\UploadedFile::fake()->image('category.webp'),
        ])->assertRedirect(route('admin.categories.index'));

        $this->post(route('admin.brands.store'), [
            'name' => 'برند نمونه',
            'slug' => 'sample-brand',
            'is_active' => '1',
            'logo' => \Illuminate\Http\UploadedFile::fake()->image('brand.webp'),
        ])->assertRedirect(route('admin.brands.index'));

        $category = Category::query()->where('slug', 'home-decor')->firstOrFail();
        $brand = Brand::query()->where('slug', 'sample-brand')->firstOrFail();
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($category->image_path);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($brand->logo_path);
    }

}
