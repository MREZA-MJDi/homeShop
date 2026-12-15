<section class="av-section" id="products" tabindex="-1" style="padding-top:0">
    <div class="av-container">
        <x-storefront.section-heading title="محصولات منتخب" description="ترکیبی از کیفیت، کاربرد و طراحی برای زندگی روزمره." :link="url('/shop')" link-label="همه محصولات" />
        @if(!empty($featuredProducts) && count($featuredProducts))
            <div class="av-product-grid">
                @foreach($featuredProducts as $product)
                    <x-storefront.product-card :product="$product" />
                @endforeach
            </div>
            @if(is_object($featuredProducts) && method_exists($featuredProducts, 'hasPages'))<x-storefront.pagination :paginator="$featuredProducts" />@endif
        @else
            <div class="av-product-grid">
                <x-storefront.empty-state class="av-grid-empty" title="محصولات منتخب به‌زودی اضافه می‌شوند" description="تا آن زمان می‌توانی همه‌ی محصولات فروشگاه را ببینی." action="/shop" action-label="رفتن به فروشگاه" />
            </div>
        @endif
    </div>
</section>
