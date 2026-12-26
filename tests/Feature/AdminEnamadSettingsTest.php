<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEnamadSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['storefront_admin.emails' => ['owner@rozhome.test']]);
        $admin = User::factory()->create(['email' => 'owner@rozhome.test']);
        $this->actingAs($admin);
    }

    private function validSettings(array $overrides = []): array
    {
        return array_merge([
            'seo_title' => 'رزهوم | انتخاب‌های سنجیده برای خانه',
            'seo_description' => 'فروشگاه لوازم خانه و آشپزخانه رزهوم.',
            'seo_index_enabled' => '0',
            'cod_enabled' => '1',
            'manual_transfer_enabled' => '0',
            'enamad_enabled' => '1',
            'enamad_id' => '123456',
            'enamad_code' => 'AbC123xyz_789',
        ], $overrides);
    }

    public function test_admin_can_save_official_enamad_credentials_and_footer_uses_trustseal_domain(): void
    {
        $this->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), $this->validSettings())
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('store_settings', ['key' => 'enamad_enabled', 'value' => '1']);
        $this->assertDatabaseHas('store_settings', ['key' => 'enamad_id', 'value' => '123456']);
        $this->assertDatabaseHas('store_settings', ['key' => 'enamad_code', 'value' => 'AbC123xyz_789']);

        $this->get(route('storefront.home'))
            ->assertOk()
            ->assertSee('https://trustseal.enamad.ir/?id=123456&Code=AbC123xyz_789')
            ->assertSee('https://trustseal.enamad.ir/logo.aspx?id=123456&amp;Code=AbC123xyz_789');
    }

    public function test_enamad_cannot_be_enabled_without_both_official_values(): void
    {
        $this->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), $this->validSettings([
                'enamad_id' => '',
                'enamad_code' => '',
            ]))
            ->assertSessionHasErrors(['enamad_id', 'enamad_code']);
    }

    public function test_invalid_enamad_identifiers_are_rejected(): void
    {
        $this->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), $this->validSettings([
                'enamad_id' => '12<script>',
                'enamad_code' => 'invalid code <script>',
            ]))
            ->assertSessionHasErrors(['enamad_id', 'enamad_code']);
    }

    public function test_disabled_enamad_is_not_rendered_in_the_public_footer(): void
    {
        $this->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), $this->validSettings(['enamad_enabled' => '0']))
            ->assertRedirect(route('admin.settings.edit'));

        $this->get(route('storefront.home'))
            ->assertOk()
            ->assertDontSee('trustseal.enamad.ir');
    }
}
