<section class="av-section" id="products" tabindex="-1">
    <div class="av-container">
        <x-storefront.section-heading eyebrow="پیشنهادهای محبوب" title="انتخاب‌هایی که ارزش دیدن دارند" description="ترکیبی از کیفیت، کاربرد و طراحی برای زندگی روزمره." :link="url('/shop')" link-label="مشاهده‌ی همه محصولات" />
        @if(!empty($featuredProducts) && count($featuredProducts))
            <div class="av-product-grid">
                @foreach($featuredProducts as $product)
                    <x-storefront.product-card :product="$product" />
                @endforeach
            </div>
            @if((is_object($featuredProducts) && method_exists($featuredProducts, 'hasPages')))<x-storefront.pagination :paginator="$featuredProducts" />@endif
        @else
            <div class="av-product-grid">
                <x-storefront.empty-state class="av-grid-empty" title="محصولات منتخب به‌زودی نمایش داده می‌شوند" description="با اتصال فهرست محصولات فروشگاه، کارت‌های محصول در این بخش قرار می‌گیرند." action="/shop" action-label="رفتن به فروشگاه" />
            </div>
        @endif
        <div class="av-products-bottom"><a class="av-btn av-btn-outline" href="{{ url('/shop') }}">رفتن به فروشگاه <x-storefront.icon name="arrow-left" size="15" /></a></div>
    </div>
</section>
