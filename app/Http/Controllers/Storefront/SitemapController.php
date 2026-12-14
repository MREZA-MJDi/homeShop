<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Product;
use App\Models\StorePage;
use App\Models\StoreSetting;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

class SitemapController extends Controller
{
    public function robots(): Response
    {
        $indexEnabled = StoreSetting::value('seo_index_enabled', '0') === '1';
        $lines = $indexEnabled
            ? ['User-agent: *', 'Allow: /', 'Disallow: /admin', 'Disallow: /account', 'Disallow: /cart', 'Disallow: /checkout', 'Disallow: /login', 'Disallow: /register']
            : ['User-agent: *', 'Disallow: /'];

        $lines[] = 'Sitemap: '.route('storefront.sitemap');

        return response(implode("\\n", $lines)."\\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        abort_unless(StoreSetting::value('seo_index_enabled', '0') === '1', 404);

        $urls = collect([
            ['loc' => route('storefront.home'), 'lastmod' => now()],
            ['loc' => route('storefront.shop.index'), 'lastmod' => now()],
            ['loc' => route('storefront.categories.index'), 'lastmod' => now()],
            ['loc' => route('storefront.blog.index'), 'lastmod' => now()],
            ['loc' => route('storefront.pages.about'), 'lastmod' => now()],
            ['loc' => route('storefront.pages.shipping'), 'lastmod' => now()],
            ['loc' => route('storefront.pages.returns'), 'lastmod' => now()],
            ['loc' => route('storefront.pages.faq'), 'lastmod' => now()],
            ['loc' => route('storefront.pages.terms'), 'lastmod' => now()],
            ['loc' => route('storefront.pages.privacy'), 'lastmod' => now()],
        ]);

        Product::query()->published()->select(['slug', 'updated_at'])->chunkById(500, function ($records) use ($urls): void {
            foreach ($records as $record) {
                $urls->push(['loc' => route('storefront.products.show', $record->slug), 'lastmod' => $record->updated_at ?? now()]);
            }
        });
        Category::query()->where('is_active', true)->select(['slug', 'updated_at'])->chunkById(500, function ($records) use ($urls): void {
            foreach ($records as $record) {
                $urls->push(['loc' => route('storefront.categories.show', $record->slug), 'lastmod' => $record->updated_at ?? now()]);
            }
        });
        BlogPost::query()->where('is_published', true)->whereNotNull('published_at')->select(['slug', 'updated_at'])->chunkById(500, function ($records) use ($urls): void {
            foreach ($records as $record) {
                $urls->push(['loc' => route('storefront.blog.show', $record->slug), 'lastmod' => $record->updated_at ?? now()]);
            }
        });
        StorePage::query()->where('is_published', true)->select(['slug', 'updated_at'])->chunkById(500, function ($records) use ($urls): void {
            foreach ($records as $record) {
                $urls->push(['loc' => route('storefront.pages.show', $record->slug), 'lastmod' => $record->updated_at ?? now()]);
            }
        });

        return response()->view('storefront.sitemap', ['urls' => $urls->unique('loc')], 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
