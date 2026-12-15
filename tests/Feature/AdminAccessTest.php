<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class AdminAccessTest extends TestCase
{
    use RefreshDatabase;
    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }
    public function test_authenticated_non_admin_is_forbidden_from_all_admin_modules(): void
    {
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);
        $customer = User::factory()->create(['email' => 'customer@rezhome.test']);
        $this->actingAs($customer)->get('/admin/products')->assertForbidden();
        $this->actingAs($customer)->get('/admin/orders')->assertForbidden();
        $this->actingAs($customer)->get('/admin/customers')->assertForbidden();
        $this->actingAs($customer)->get('/admin/coupons')->assertForbidden();
        $this->actingAs($customer)->get('/admin/shipping')->assertForbidden();
        $this->actingAs($customer)->get('/admin/settings')->assertForbidden();
        $this->actingAs($customer)->get('/admin/testimonials')->assertForbidden();
    }
    public function test_allowlisted_but_unverified_email_cannot_open_admin(): void
    {
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);
        $unverified = User::factory()->unverified()->create(['email' => 'owner@rezhome.test']);
        $this->actingAs($unverified)->get('/admin')->assertForbidden();
    }
    public function test_allowlisted_verified_admin_is_redirected_to_dashboard_after_login(): void
    {
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);
        User::factory()->create([
            'email' => 'owner@rezhome.test',
            'email_verified_at' => now(),
            'password' => Hash::make('Password123!'),
        ]);

        $this->post(route('login.store'), [
            'login' => 'owner@rezhome.test',
            'password' => 'Password123!',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_customer_login_stays_in_customer_account(): void
    {
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);
        User::factory()->create([
            'email' => 'customer@rezhome.test',
            'password' => Hash::make('Password123!'),
        ]);

        $this->post(route('login.store'), [
            'login' => 'customer@rezhome.test',
            'password' => 'Password123!',
        ])->assertRedirect(route('storefront.account.index'));
    }

    public function test_customer_cannot_be_sent_back_to_admin_after_login(): void
    {
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);
        User::factory()->create([
            'email' => 'customer@rezhome.test',
            'password' => Hash::make('Password123!'),
        ]);

        $this->withSession(['url.intended' => route('admin.dashboard')])
            ->post(route('login.store'), [
                'login' => 'customer@rezhome.test',
                'password' => 'Password123!',
            ])
            ->assertRedirect(route('storefront.account.index'));
    }


    public function test_admin_dashboard_exposes_working_cms_shortcuts_and_testimonials_module(): void
    {
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);
        $admin = User::factory()->create(['email' => 'owner@rezhome.test']);

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee(route('admin.products.create'))
            ->assertSee(route('admin.orders.index'))
            ->assertSee(route('admin.marketing.sections.index'))
            ->assertSee(route('admin.settings.edit'))
            ->assertSee(route('admin.testimonials.index'));

        $this->actingAs($admin)->get('/admin/testimonials')->assertOk();
    }

    public function test_dashboard_rejects_malformed_report_dates(): void
    {
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);
        $admin = User::factory()->create(['email' => 'owner@rezhome.test']);

        $this->actingAs($admin)->get('/admin?from=not-a-date')
            ->assertSessionHasErrors('from');
    }

    public function test_allowlisted_verified_admin_can_open_dashboard_and_catalog(): void
    {
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);
        $admin = User::factory()->create(['email' => 'owner@rezhome.test']);
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/categories')->assertOk();
    }
}
