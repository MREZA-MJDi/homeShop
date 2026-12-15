@extends('layouts.storefront')
@section('title', data_get($product, 'seo_title') ?: data_get($product, 'name', 'جزئیات محصول').' | رزهوم')
@section('meta_description', data_get($product, 'seo_description') ?: data_get($product, 'short_description', ''))
@section('content')
@php
    $productName = data_get($product, 'name', 'محصول');
    $productImage = data_get($product, 'image_url', data_get($product, 'image'));
    $productPrice = data_get($product, 'price', 0);
    $productUrl = data_get($product, 'url', url('/products/'.data_get($product, 'slug')));
@endphp
<section class="av-page-hero"><div class="av-container"><x-storefront.breadcrumb :items="[['label'=>'فروشگاه','url'=>url('/shop')], ['label'=>data_get($product,'category.name','دسته‌بندی'),'url'=>data_get($product,'category.url',url('/categories'))], ['label'=>$productName]]" /></div></section>
<section class="av-page-body"><div class="av-container">
    <div class="av-product-detail">
        <div class="av-product-gallery">
            <div class="av-product-gallery__main" data-product-gallery-main>
                @if($productImage)<img src="{{ $productImage }}" alt="{{ $productName }}" fetchpriority="high">@else<span class="av-product-placeholder"><x-storefront.icon name="package" size="82"/></span>@endif
                @if(data_get($product,'badge'))<span class="av-product-badge">{{ data_get($product,'badge') }}</span>@endif
            </div>
            @if(!empty(data_get($product,'gallery')))
                <div class="av-product-gallery__thumbs">
                    @foreach(data_get($product,'gallery') as $image)<button type="button" class="av-product-thumb {{ $loop->first ? 'is-active' : '' }}" data-gallery-image="{{ $image }}"><img src="{{ $image }}" alt="{{ $productName }} - تصویر {{ $loop->iteration }}" loading="lazy"></button>@endforeach
                </div>
            @endif
        </div>
        <div class="av-product-summary">
            <div class="av-product-summary__top">
                @if(data_get($product,'category.name'))<a class="av-page-kicker" href="{{ data_get($product,'category.url',url('/categories')) }}">{{ data_get($product,'category.name') }}</a>@endif
                @if(data_get($product,'is_available',true))<span class="av-status">موجود در انبار</span>@else<span class="av-status av-status--unavailable">ناموجود</span>@endif
            </div>
            <h1>{{ $productName }}</h1>
            <div class="av-product-meta">
                @if(!is_null(data_get($product,'rating')))<span><strong>{{ data_get($product,'rating') }}</strong> از ۵ · {{ data_get($product,'reviews_count',0) }} دیدگاه</span>@endif
                @if(data_get($product,'sku'))<span>شناسه کالا: {{ data_get($product,'sku') }}</span>@endif
                @if(data_get($product,'brand.name'))<span>برند: {{ data_get($product,'brand.name') }}</span>@endif
            </div>
            @if(data_get($product,'short_description'))<p class="av-product-lead">{{ data_get($product,'short_description') }}</p>@endif
            @if(!empty(data_get($product,'highlights')))
                <div class="av-product-spec-list">@foreach(data_get($product,'highlights') as $highlight)<div class="av-product-spec"><x-storefront.icon name="check-circle" size="16"/>{{ $highlight }}</div>@endforeach</div>
            @endif
            @if(!empty(data_get($product,'variants')))
                <div class="av-product-variants"><strong class="av-label">انتخاب ویژگی</strong><div class="av-variant-list">@foreach(data_get($product,'variants') as $variant)<label class="av-variant"><input type="radio" name="variant_id" value="{{ data_get($variant,'id') }}" form="addProductForm" data-variant-price="{{ (data_get($variant,'price') ?? $productPrice) }}" data-variant-compare-at="{{ (data_get($variant,'compare_at_price') ?? data_get($product,'compare_at_price')) }}" data-variant-stock="{{ (data_get($variant,'stock') ?? data_get($product,'stock')) }}" @checked($loop->first)><span>{{ data_get($variant,'label') }}</span></label>@endforeach</div></div>
            @endif
            <div class="av-product-buybox">
                <div class="av-product-buybox__top"><div><small class="av-muted">قیمت نهایی</small><div data-product-price><x-storefront.price :value="$productPrice" :compare-at="data_get($product,'compare_at_price')" /></div></div><span class="av-muted av-small">{{ data_get($product,'shipping_note','هزینه ارسال در مرحله بعد محاسبه می‌شود.') }}</span></div>
                @if(data_get($product,'is_available',true))
                    <form id="addProductForm" method="POST" action="{{ url('/cart/items') }}" class="av-product-buybox__actions" data-cart-add-form>
                        @csrf<input type="hidden" name="product_id" value="{{ data_get($product,'id') }}">
                        <x-storefront.quantity name="quantity" :value="1" :max="data_get($product,'stock')" />
                        <button class="av-btn av-btn-primary av-product-submit" type="submit">افزودن به سبد خرید <x-storefront.icon name="cart" size="17"/></button>
                    </form>
                @else
                    <button class="av-btn av-btn-secondary av-btn-block" type="button" disabled>فعلاً ناموجود است</button>
                @endif
                <div class="av-product-spec-list"><div class="av-product-spec"><x-storefront.icon name="truck" size="16"/>ارسال به سراسر کشور</div><div class="av-product-spec"><x-storefront.icon name="shield-check" size="16"/>ضمانت اصالت کالا</div></div>
            </div>
        </div>
    </div>
    <div class="av-product-tabs av-surface" data-tabs>
        <div class="av-tab-list" role="tablist"><button class="av-tab-button is-active" type="button" data-tab-target="description" role="tab" aria-selected="true">معرفی محصول</button><button class="av-tab-button" type="button" data-tab-target="specifications" role="tab" aria-selected="false">مشخصات فنی</button><button class="av-tab-button" type="button" data-tab-target="reviews" role="tab" aria-selected="false">دیدگاه‌ها ({{ count((array) data_get($product,'reviews',[])) }})</button><button class="av-tab-button" type="button" data-tab-target="shipping" role="tab" aria-selected="false">ارسال و بازگشت</button></div>
        <section class="av-tab-panel" data-tab-panel="description">{!! \App\Support\Storefront\HtmlSanitizer::clean(data_get($product,'description_html') ?: '<p>توضیحات تکمیلی این محصول پس از اتصال محتوای محصول نمایش داده می‌شود.</p>') !!}</section>
        <section class="av-tab-panel" data-tab-panel="specifications" hidden><table class="av-spec-table"><tbody>@forelse(data_get($product,'specifications',[]) as $spec)<tr><th>{{ data_get($spec,'label') }}</th><td>{{ data_get($spec,'value') }}</td></tr>@empty<tr><td colspan="2">مشخصات فنی ثبت نشده است.</td></tr>@endforelse</tbody></table></section>
        <section class="av-tab-panel" data-tab-panel="reviews" hidden>
            @forelse(data_get($product,'reviews',[]) as $review)
                <article class="av-review"><strong>{{ data_get($review,'customer_name') }}</strong><small>{{ data_get($review,'created_at') }}</small><p>{{ data_get($review,'body') }}</p></article>
            @empty
                <p>هنوز دیدگاهی برای این محصول ثبت نشده است.</p>
            @endforelse
            <div class="av-review-form-wrap">
                <h3>تجربه‌ات را درباره این محصول بنویس</h3>
                @auth
                    <form class="av-review-form" method="POST" action="{{ url('/products/'.data_get($product,'slug').'/reviews') }}">
                        @csrf
                        <div class="av-field"><label class="av-label" for="reviewRating">امتیاز شما</label><select class="av-select" id="reviewRating" name="rating" required><option value="5">۵ - عالی</option><option value="4">۴ - خوب</option><option value="3">۳ - معمولی</option><option value="2">۲ - ضعیف</option><option value="1">۱ - خیلی ضعیف</option></select></div>
                        <div class="av-field"><label class="av-label" for="reviewBody">متن دیدگاه</label><textarea class="av-textarea" id="reviewBody" name="body" rows="4" required>{{ old('body') }}</textarea></div>
                        <button class="av-btn av-btn-primary" type="submit">ثبت دیدگاه</button>
                    </form>
                @else
                    <p class="av-muted">برای ثبت دیدگاه ابتدا <a class="av-inline-link" href="{{ url('/login') }}">وارد حساب کاربری</a> شو.</p>
                @endauth
            </div>
        </section>
        <section class="av-tab-panel" data-tab-panel="shipping" hidden><p>جزئیات ارسال، زمان تحویل و شرایط بازگشت کالا در این بخش نمایش داده می‌شود.</p><a href="{{ url('/shipping') }}" class="av-inline-link">راهنمای ارسال</a></section>
    </div>
    @if(!empty($relatedProducts) && count($relatedProducts))
        <section class="av-section"><x-storefront.section-heading eyebrow="انتخاب‌های مکمل" title="محصولات مرتبط"/><div class="av-product-grid">@foreach($relatedProducts as $related)<x-storefront.product-card :product="$related"/>@endforeach</div></section>
    @endif
</div></section>
@endsection

@push('scripts')
<script>
(function () {
    const updateVariant = (option) => {
        if (!option) return;
        const root = document.querySelector('[data-product-price]');
        const price = root?.querySelector('[data-price-value]');
        const strong = price;
        if (strong) {
            const amount = Number(option.dataset.variantPrice || 0);
            const unit = strong.querySelector('small')?.textContent || 'تومان';
            strong.dataset.priceValue = String(amount);
            strong.firstChild.textContent = new Intl.NumberFormat('fa-IR').format(amount) + ' ';
            let compare = root.querySelector('[data-compare-value]');
            const compareAmount = Number(option.dataset.variantCompareAt || 0);
            if (compareAmount > amount) {
                if (!compare) {
                    compare = document.createElement('del');
                    const priceBox = root.querySelector('.av-price');
                    priceBox?.insertBefore(compare, strong);
                }
                compare.dataset.compareValue = String(compareAmount);
                compare.textContent = new Intl.NumberFormat('fa-IR').format(compareAmount) + ' ' + unit;
            } else {
                compare?.remove();
            }
        }

        const max = Math.max(0, Number(option.dataset.variantStock || 0));
        const quantity = document.querySelector('#addProductForm input[name="quantity"]');
        if (quantity) {
            quantity.max = String(max);
            quantity.value = max > 0 ? String(Math.min(Number(quantity.value || 1), max)) : '1';
        }
        const submit = document.querySelector('#addProductForm button[type="submit"]');
        if (submit) submit.disabled = max < 1;
    };

    document.addEventListener('change', (event) => {
        if (event.target.matches('input[name="variant_id"][data-variant-price]')) updateVariant(event.target);
    });
    updateVariant(document.querySelector('input[name="variant_id"][data-variant-price]:checked'));
})();
</script>
@endpush
