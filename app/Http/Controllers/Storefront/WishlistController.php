<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Storefront\ProductPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    private const KEY = 'avand_storefront_wishlist';

    public function index(ProductPresenter $presenter): View
    {
        $ids = array_values(array_unique(array_map('intval', session()->get(self::KEY, []))));
        $products = Product::query()->published()->whereIn('id', $ids)
            ->with(['category:id,name,slug,icon', 'brand:id,name,slug'])
            ->withAvg('approvedReviews as rating', 'rating')->withCount('approvedReviews as reviews_count')
            ->get()->map(fn (Product $product) => $presenter->card($product));
        return view('storefront.wishlist.index', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['product_id' => ['required', 'integer', 'exists:products,id']]);
        Product::query()->published()->findOrFail($data['product_id']);
        $ids = array_map('intval', session()->get(self::KEY, []));
        $ids[] = (int) $data['product_id'];
        session()->put(self::KEY, array_values(array_unique($ids)));
        return back()->with('success', 'محصول به علاقه‌مندی‌ها اضافه شد.');
    }

    public function destroy(int $productId)
    {
        $ids = array_map('intval', session()->get(self::KEY, []));
        session()->put(self::KEY, array_values(array_diff($ids, [$productId])));
        return back()->with('success', 'محصول از علاقه‌مندی‌ها حذف شد.');
    }
}
