@props(['product', 'inWishlist' => false])
@php
    $id = data_get($product, 'id');
    $name = data_get($product, 'name', data_get($product, 'title', 'محصول'));
    $url = data_get($product, 'url', url('/products/'.data_get($product, 'slug', $id)));
    $image = data_get($product, 'image_url', data_get($product, 'image'));
    $category = data_get($product, 'category.name', data_get($product, 'category_name'));
    $price = data_get($product, 'price', 0);
    $compareAt = data_get($product, 'compare_at_price');
    $badge = data_get($product, 'badge');
    $rating = data_get($product, 'rating');
    $ratingCount = data_get($product, 'reviews_count');
    $available = data_get($product, 'is_available', true);
@endphp
<article {{ $attributes->class(['av-product-card']) }}>
    <div class="av-product-image">
        @if($badge)<span class="av-product-badge">{{ $badge }}</span>@endif
        <form method="POST" action="{{ $inWishlist ? url('/wishlist/items/'.$id) : url('/wishlist/items') }}" class="av-product-wish-form">
            @csrf
            @if($inWishlist) @method('DELETE') @else <input type="hidden" name="product_id" value="{{ $id }}"> @endif
            <button class="av-wish-button {{ $inWishlist ? 'is-active' : '' }}" type="submit" aria-label="{{ $inWishlist ? 'حذف '.$name.' از علاقه‌مندی‌ها' : 'افزودن '.$name.' به علاقه‌مندی‌ها' }}" data-wishlist-toggle>
                <x-storefront.icon name="heart" size="17" />
            </button>
        </form>
        <form method="POST" action="{{ url('/compare/items') }}" class="av-product-compare-form">
            @csrf
            <input type="hidden" name="product_id" value="{{ $id }}">
            <button class="av-compare-button" type="submit" aria-label="مقایسه {{ $name }}" title="افزودن به مقایسه">
                <x-storefront.icon name="compare" size="17" />
            </button>
        </form>
        <a href="{{ $url }}" class="av-product-image__link" tabindex="-1" aria-hidden="true">
            @if($image)
                <img src="{{ $image }}" alt="{{ $name }}" loading="lazy">
            @else
                <span class="av-product-placeholder"><x-storefront.icon name="package" size="62" /></span>
            @endif
        </a>
    </div>
    <div class="av-product-info">
        @if($category)<span class="av-product-category">{{ $category }}</span>@endif
        <h3><a href="{{ $url }}">{{ $name }}</a></h3>
        @if(data_get($product, 'short_description'))<p class="av-product-description">{{ data_get($product, 'short_description') }}</p>@endif
        @if(!is_null($rating))
            <div class="av-rating" aria-label="امتیاز {{ $rating }} از ۵">{{ str_repeat('★', max(0, min(5, (int) round($rating)))) }}{{ str_repeat('☆', 5 - max(0, min(5, (int) round($rating)))) }} <span>({{ $ratingCount ?? 0 }} دیدگاه)</span></div>
        @endif
        <div class="av-product-bottom">
            <x-storefront.price :value="$price" :compare-at="$compareAt" />
            <form method="POST" action="{{ url('/cart/items') }}" data-cart-add-form>
                @csrf
                <input type="hidden" name="product_id" value="{{ $id }}">
                <input type="hidden" name="quantity" value="1">
                <button class="av-add-button" type="submit" @disabled(!$available) aria-label="افزودن {{ $name }} به سبد خرید">
                    @if($available)<x-storefront.icon name="plus" size="18" />@else<x-storefront.icon name="close" size="18" />@endif
                </button>
            </form>
        </div>
        @unless($available)<small class="av-product-unavailable">ناموجود</small>@endunless
    </div>
</article>
