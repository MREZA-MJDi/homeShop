<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Support\Storefront\ProductPresenter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function shop(Request $request, ProductPresenter $presenter)
    {
        // Backward compatibility: old search links used /shop?q=... .
        // Normalize them to the one canonical search endpoint.
        if ($request->filled('q')) {
            return redirect()->route('storefront.search', $request->query());
        }

        return $this->listing($request, $presenter, 'storefront.shop.index');
    }

    public function category(Request $request, string $slug, ProductPresenter $presenter): View
    {
        $category = Category::query()->active()->where('slug', $slug)->firstOrFail();
        return $this->listing($request, $presenter, 'storefront.shop.category', $category);
    }

    public function offers(Request $request, ProductPresenter $presenter): View
    {
        $products = Product::query()->published()->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price')
            ->with(['category:id,name,slug,icon', 'brand:id,name,slug'])
            ->withAvg('approvedReviews as rating', 'rating')->withCount('approvedReviews as reviews_count')
            ->orderByDesc('is_featured')->latest()
            ->paginate((int) config('storefront.pagination.products', 12));
        $products->through(fn (Product $product) => $presenter->card($product));
        return view('storefront.shop.offers', compact('products'));
    }

    public function categories(): View
    {
        $categories = Category::query()->active()->withCount(['products' => fn ($q) => $q->published()])
            ->orderBy('sort_order')->orderBy('name')->get();
        return view('storefront.categories.index', compact('categories'));
    }

    public function search(Request $request, ProductPresenter $presenter)
    {
        if (!$request->query->has('q')) {
            return redirect()->route('storefront.shop.index');
        }

        $validated = $request->validate([
            'q' => ['required', 'string', 'max:120'],
        ]);

        $term = trim($validated['q']);
        if ($term === '') {
            return redirect()->route('storefront.shop.index');
        }

        $request->query->set('q', $term);

        return $this->listing($request, $presenter, 'storefront.search.index');
    }

    private function listing(Request $request, ProductPresenter $presenter, string $view, ?Category $category = null, bool $offersOnly = false): View
    {
        $query = Product::query()->published()
            ->with(['category:id,name,slug,icon', 'brand:id,name,slug'])
            ->withAvg('approvedReviews as rating', 'rating')
            ->withCount('approvedReviews as reviews_count');

        if ($category) {
            $query->where('category_id', $category->id);
        }
        if ($offersOnly) {
            $query->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price');
        }

        $search = trim((string) $request->query('q', ''));
        $search = mb_substr($search, 0, 120);
        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('name', 'like', '%'.$search.'%')
                    ->orWhere('sku', 'like', '%'.$search.'%')
                    ->orWhere('short_description', 'like', '%'.$search.'%')
                    ->orWhereHas('brand', fn (Builder $brand) => $brand->where('name', 'like', '%'.$search.'%'))
                    ->orWhereHas('category', fn (Builder $cat) => $cat->where('name', 'like', '%'.$search.'%'));
            });
        }

        $categorySlugs = array_filter((array) $request->query('category', []));
        if ($categorySlugs) {
            $query->whereHas('category', fn (Builder $q) => $q->whereIn('slug', $categorySlugs));
        }

        $brandSlugs = array_filter((array) $request->query('brand', []));
        if ($brandSlugs) {
            $query->whereHas('brand', fn (Builder $q) => $q->whereIn('slug', $brandSlugs));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', max(0, (int) $request->query('min_price')));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', max(0, (int) $request->query('max_price')));
        }
        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }
        if ($request->boolean('has_discount')) {
            $query->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price');
        }

        match ($request->query('sort', 'popular')) {
            'newest' => $query->orderByDesc('published_at')->orderByDesc('id'),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('reviews_count'),
            default => $query->orderByDesc('is_featured')->orderByDesc('reviews_count')->orderByDesc('id'),
        };

        $products = $query->paginate((int) config('storefront.pagination.products', 12))->withQueryString();
        $products->through(fn (Product $product) => $presenter->card($product));

        $categories = Category::query()->active()->withCount(['products' => fn ($q) => $q->published()])->orderBy('sort_order')->get();
        $brands = Brand::query()->active()->orderBy('name')->get(['id', 'name', 'slug']);
        $pageTitle = $category?->name ?? ($offersOnly ? 'پیشنهادهای ویژه' : ($search !== '' ? 'نتایج جستجو' : 'فروشگاه آوند'));
        $pageKicker = $category ? 'دسته‌بندی محصولات' : ($offersOnly ? 'قیمت‌های منتخب' : 'کاتالوگ محصولات');
        $pageDescription = $category?->description ?? ($offersOnly ? 'محصولات دارای تخفیف فعال را بررسی کن.' : 'محصولات کاربردی و خوش‌ساخت برای خانه و آشپزخانه را بررسی و مقایسه کن.');
        $breadcrumbs = $category
            ? [['label' => 'فروشگاه', 'url' => route('storefront.shop.index')], ['label' => $category->name]]
            : [['label' => $offersOnly ? 'پیشنهادها' : ($search !== '' ? 'جستجو' : 'فروشگاه')]];

        return view($view, compact('products', 'categories', 'brands', 'category', 'pageTitle', 'pageKicker', 'pageDescription', 'breadcrumbs', 'search') + ['query' => $search]);
    }
}
