<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
    }
    public function test_allowlisted_but_unverified_email_cannot_open_admin(): void
    {
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);
        $unverified = User::factory()->unverified()->create(['email' => 'owner@rezhome.test']);
        $this->actingAs($unverified)->get('/admin')->assertForbidden();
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
