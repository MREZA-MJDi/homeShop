<?php

namespace App\Support\Storefront;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductPresenter
{
    public function card(Product $product): array
    {
        $product->loadMissing(['category:id,name,slug,icon', 'brand:id,name,slug']);
        $attributes = $product->getAttributes();
        $rating = array_key_exists('rating', $attributes) ? $product->getAttribute('rating') : $product->approvedReviews()->avg('rating');
        $reviewsCount = array_key_exists('reviews_count', $attributes) ? $product->getAttribute('reviews_count') : $product->approvedReviews()->count();
        $compareAt = $product->compare_at_price;

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'url' => route('storefront.products.show', $product->slug),
            'sku' => $product->sku,
            'image_url' => $this->imageUrl($product->image_path),
            'category' => $product->category ? ['name' => $product->category->name, 'url' => route('storefront.categories.show', $product->category->slug)] : null,
            'category_name' => $product->category?->name,
            'category_icon' => $product->category?->icon ?? 'package',
            'brand' => $product->brand ? ['name' => $product->brand->name] : null,
            'price' => (int) $product->price,
            'compare_at_price' => $compareAt,
            'short_description' => $product->short_description,
            'seo_title' => $product->seo_title,
            'seo_description' => $product->seo_description,
            'rating' => $rating === null ? null : round((float) $rating, 1),
            'reviews_count' => (int) $reviewsCount,
            'badge' => $this->badge($product),
            'is_available' => $product->stock > 0,
            'stock' => (int) $product->stock,
        ];
    }

    public function detail(Product $product): array
    {
        $data = $this->card($product);
        $gallery = collect($product->gallery ?? [])->filter()->map(fn ($path) => $this->imageUrl($path))->filter()->values()->all();
        $reviews = $product->approvedReviews()->with('user:id,name')->latest()->limit(30)->get();

        return array_merge($data, [
            'gallery' => $gallery,
            'description_html' => $product->description_html,
            'highlights' => $product->highlights ?? [],
            'variants' => $product->variants ?? [],
            'specifications' => $product->specifications ?? [],
            'shipping_note' => 'هزینه ارسال در مرحله ثبت سفارش محاسبه می‌شود.',
            'reviews' => $reviews->map(fn ($review) => [
                'customer_name' => $review->user?->name ?? 'خریدار',
                'created_at' => $review->created_at?->format('Y/m/d'),
                'body' => $review->body,
                'rating' => $review->rating,
            ])->all(),
        ]);
    }

    public function imageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    private function badge(Product $product): ?string
    {
        if ($product->compare_at_price && $product->compare_at_price > $product->price) {
            return 'پیشنهاد ویژه';
        }

        return $product->is_featured ? 'منتخب رزهوم' : null;
    }
}
