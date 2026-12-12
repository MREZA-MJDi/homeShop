<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductReview;
use App\Support\Storefront\ProductPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(string $slug, ProductPresenter $presenter): View
    {
        $productModel = Product::query()->published()
            ->with(['category:id,name,slug,icon', 'brand:id,name,slug'])
            ->withAvg('approvedReviews as rating', 'rating')
            ->withCount('approvedReviews as reviews_count')
            ->where('slug', $slug)->firstOrFail();

        $product = $presenter->detail($productModel);
        $relatedProducts = Product::query()->published()->where('id', '!=', $productModel->id)
            ->when($productModel->category_id, fn ($q) => $q->where('category_id', $productModel->category_id))
            ->with(['category:id,name,slug,icon', 'brand:id,name,slug'])
            ->withAvg('approvedReviews as rating', 'rating')->withCount('approvedReviews as reviews_count')
            ->latest()->limit(4)->get()->map(fn (Product $item) => $presenter->card($item));

        return view('storefront.products.show', compact('product', 'relatedProducts'));
    }

    public function review(Request $request, string $slug)
    {
        $product = Product::query()->published()->where('slug', $slug)->firstOrFail();
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        ProductReview::query()->updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $request->user()->id],
            ['rating' => $data['rating'], 'body' => trim($data['body']), 'is_approved' => false],
        );

        return back()->with('success', 'دیدگاهت ثبت شد و پس از بررسی نمایش داده می‌شود.');
    }
}
