<?php

namespace Tests\\Feature;

use App\\Models\\User;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Tests\\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_authenticated_non_admin_is_forbidden_from_admin_dashboard(): void
    {
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);

        $user = User::factory()->create(['email' => 'customer@rezhome.test']);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_allowlisted_admin_can_open_dashboard(): void
    {
        config(['storefront_admin.emails' => ['owner@rezhome.test']]);

        $admin = User::factory()->create(['email' => 'owner@rezhome.test']);

        $this->actingAs($admin)->get('/admin')->assertOk();
    }
}
