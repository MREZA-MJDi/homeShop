<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Product;
use App\Models\StorefrontSection;
use App\Models\StorefrontTestimonial;
use App\Support\Storefront\ProductPresenter;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(ProductPresenter $presenter): View
    {
        $categories = Category::query()
            ->active()
            ->whereNull('parent_id')
            ->withCount(['products' => fn ($query) => $query->published()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(8)
            ->get();

        $featured = Product::query()
            ->published()
            ->with(['category:id,name,slug,icon', 'brand:id,name,slug'])
            ->withAvg('approvedReviews as rating', 'rating')
            ->withCount('approvedReviews as reviews_count')
            ->orderByDesc('is_featured')
            ->latest('id')
            ->limit(8)
            ->get()
            ->map(fn (Product $product) => $presenter->card($product));

        $testimonials = StorefrontTestimonial::query()
            ->active()
            ->limit(8)
            ->get();

        $latestArticles = BlogPost::query()
            ->published()
            ->latest('published_at')
            ->limit(3)
            ->get()
            ->map(function (BlogPost $post): array {
                $cover = $post->cover_path;
                if ($cover && !str_starts_with($cover, 'http://') && !str_starts_with($cover, 'https://')) {
                    $cover = Storage::disk('public')->url($cover);
                }

                return [
                    'title' => $post->title,
                    'slug' => $post->slug,
                    'excerpt' => $post->excerpt,
                    'cover_url' => $cover,
                    'published_at_label' => $post->published_at?->format('Y/m/d') ?? '',
                ];
            });

        $homeSections = StorefrontSection::query()->active()->get()->keyBy('section_key');

        return view('storefront.home.index', compact(
            'categories', 'featured', 'testimonials', 'latestArticles', 'homeSections'
        ))->with('featuredProducts', $featured);
    }
}
