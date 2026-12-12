<section class="av-page-hero">
    <div class="av-container av-page-hero__inner">
        <div>
            <x-storefront.breadcrumb :items="$breadcrumbs ?? [['label' => 'فروشگاه']]" />
            <span class="av-page-kicker">{{ $pageKicker ?? 'مجموعه محصولات' }}</span>
            <h1 class="av-page-title">{{ $pageTitle ?? 'فروشگاه رزهوم' }}</h1>
            <p class="av-page-description">{{ $pageDescription ?? 'محصولات کاربردی و خوش‌ساخت برای خانه و آشپزخانه را بررسی و مقایسه کن.' }}</p>
        </div>
        <a href="{{ url('/categories') }}" class="av-btn av-btn-secondary"><x-storefront.icon name="grid" size="16"/> مرور دسته‌بندی‌ها</a>
    </div>
</section>
<section class="av-page-body">
    <div class="av-container">
        <div class="av-shop-layout">
            <aside class="av-filter-panel av-surface" id="shopFilters">
                <div class="av-surface__head"><h2 class="av-surface__title">فیلتر محصولات</h2><a class="av-inline-link av-small" href="{{ url()->current() }}">حذف فیلترها</a></div>
                <form action="{{ url()->current() }}" method="GET" class="av-filter-panel__body">
                    @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
                    <div class="av-filter-group">
                        <h3 class="av-filter-group__title">دسته‌بندی</h3>
                        @foreach(($categories ?? []) as $category)
                            <label class="av-filter-option"><span><input type="checkbox" name="category[]" value="{{ data_get($category,'slug') }}" @checked(in_array(data_get($category,'slug'), (array)request('category', [])))>{{ data_get($category,'name') }}</span><small>{{ data_get($category,'products_count') }}</small></label>
                        @endforeach
                    </div>
                    @if(!empty($brands))
                    <div class="av-filter-group">
                        <h3 class="av-filter-group__title">برند</h3>
                        @foreach($brands as $brand)
                            <label class="av-filter-option"><span><input type="checkbox" name="brand[]" value="{{ data_get($brand,'slug') }}" @checked(in_array(data_get($brand,'slug'), (array)request('brand', [])))>{{ data_get($brand,'name') }}</span></label>
                        @endforeach
                    </div>
                    @endif
                    <div class="av-filter-group">
                        <h3 class="av-filter-group__title">محدوده قیمت <small>تومان</small></h3>
                        <div class="av-price-range"><input class="av-input" type="number" name="min_price" min="0" placeholder="از" value="{{ request('min_price') }}"><input class="av-input" type="number" name="max_price" min="0" placeholder="تا" value="{{ request('max_price') }}"></div>
                    </div>
                    <div class="av-filter-group">
                        <label class="av-filter-option"><span><input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))>فقط کالاهای موجود</span></label>
                        <label class="av-filter-option"><span><input type="checkbox" name="has_discount" value="1" @checked(request()->boolean('has_discount'))>فقط کالاهای تخفیف‌دار</span></label>
                    </div>
                    <button class="av-btn av-btn-primary av-btn-block" type="submit">اعمال فیلترها</button>
                </form>
            </aside>
            <div class="av-shop-main">
                <div class="av-shop-toolbar">
                    <div class="av-shop-toolbar__start">
                        <button class="av-btn av-btn-secondary av-filter-mobile-trigger" type="button" data-filter-toggle><x-storefront.icon name="filter" size="15"/> فیلترها</button>
                        <span class="av-shop-toolbar__count">{{ (is_object($products ?? null) && method_exists($products, 'total')) ? $products->total() : count($products ?? []) }} محصول</span>
                    </div>
                    <div class="av-shop-toolbar__end">
                        <label class="av-small av-muted" for="shopSort">مرتب‌سازی:</label>
                        <form action="{{ url()->current() }}" method="GET">
                            @foreach(request()->except('sort','page') as $key => $value)
                                @foreach((array)$value as $item)<input type="hidden" name="{{ $key }}{{ is_array($value) ? '[]' : '' }}" value="{{ $item }}">@endforeach
                            @endforeach
                            <select class="av-select" id="shopSort" name="sort" data-auto-submit>
                                <option value="popular" @selected(request('sort','popular') === 'popular')>محبوب‌ترین</option>
                                <option value="newest" @selected(request('sort') === 'newest')>جدیدترین</option>
                                <option value="price_asc" @selected(request('sort') === 'price_asc')>ارزان‌ترین</option>
                                <option value="price_desc" @selected(request('sort') === 'price_desc')>گران‌ترین</option>
                                <option value="rating" @selected(request('sort') === 'rating')>بالاترین امتیاز</option>
                            </select>
                        </form>
                        <div class="av-shop-toolbar__view" aria-label="نحوه نمایش"><button class="av-view-button is-active" type="button" data-grid-view="grid" aria-label="نمایش شبکه‌ای"><x-storefront.icon name="grid" size="16"/></button><button class="av-view-button" type="button" data-grid-view="list" aria-label="نمایش فهرستی"><x-storefront.icon name="list" size="16"/></button></div>
                    </div>
                </div>
                @if(!empty($products) && count($products))
                    <div class="av-product-grid" id="shopProductGrid">
                        @foreach($products as $product)<x-storefront.product-card :product="$product" />@endforeach
                    </div>
                    @if(is_object($products ?? null) && method_exists($products, 'hasPages') && $products->hasPages())<x-storefront.pagination :paginator="$products" />@endif
                @else
                    <div class="av-surface"><x-storefront.empty-state title="محصولی با این مشخصات پیدا نشد" description="فیلترها را تغییر بده یا همه محصولات را ببین." action="/shop" action-label="نمایش همه محصولات" icon="search" /></div>
                @endif
            </div>
        </div>
    </div>
</section>
