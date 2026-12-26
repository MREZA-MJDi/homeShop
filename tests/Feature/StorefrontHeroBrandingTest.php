<?php

namespace Tests\Feature;

use Tests\TestCase;

class StorefrontHeroBrandingTest extends TestCase
{
    public function test_homepage_uses_the_new_full_width_retail_banner_and_persian_hero_copy(): void
    {
        $this->get(route('storefront.home'))
            ->assertOk()
            ->assertSee('hero-rozhome-retail.avif')
            ->assertSee('خانه‌ای دلنشین‌تر')
            ->assertDontSee('ROZHOME SHOP')
            ->assertDontSee('HOME APPLIANCES & LIVING');
    }
}
