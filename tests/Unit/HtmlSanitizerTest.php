<?php

namespace Tests\Unit;

use App\Support\Storefront\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_it_removes_executable_markup_and_unsafe_attributes(): void
    {
        $clean = HtmlSanitizer::clean('<p onclick="alert(1)">سلام <strong>خانه</strong></p><script>alert(2)</script><a href="javascript:alert(3)" onmouseover="alert(4)">پیوند</a>');

        $this->assertStringContainsString('<strong>خانه</strong>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('onmouseover', $clean);
    }

    public function test_it_keeps_safe_links_and_adds_safe_target_attributes(): void
    {
        $clean = HtmlSanitizer::clean('<a href="https://example.com" target="_blank">لینک</a>');

        $this->assertStringContainsString('href="https://example.com"', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
    }

    public function test_it_removes_data_and_javascript_image_sources(): void
    {
        $clean = HtmlSanitizer::clean('<img src="data:image/svg+xml,<svg onload=alert(1)>" alt="bad"><img src="/storage/products/item.webp" alt="safe">');

        $this->assertStringNotContainsString('data:', $clean);
        $this->assertStringContainsString('/storage/products/item.webp', $clean);
    }
}
