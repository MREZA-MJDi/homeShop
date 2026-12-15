<header class="av-site-header {{ ($isHome ?? false) ? '' : 'av-site-header--inner' }}" id="siteHeader">
    <div class="av-container av-header-inner">
        <a class="av-brand" href="{{ url('/') }}" aria-label="صفحه اصلی رزهوم شاپ">
            <span class="av-brand-mark"><x-storefront.icon name="rozhome" size="30" /></span>
            <span class="av-brand-name"><strong>{{ config('storefront.name', 'رزهوم شاپ') }}</strong><small>لوازم خانه، انتخاب هوشمند</small></span>
        </a>
        <nav class="av-main-nav" aria-label="ناوبری اصلی">
            <a href="{{ url('/') }}" @if($isHome ?? false) aria-current="page" class="av-active" @endif>صفحه اصلی</a>
            <a href="{{ url('/shop') }}">فروشگاه</a>
            <a href="{{ url('/categories') }}">دسته‌بندی‌ها</a>
            <a href="{{ url('/offers') }}">پیشنهادها</a>
            <a href="{{ url('/blog') }}">مجله خانه</a>
            <a href="{{ url('/contact') }}">ارتباط با ما</a>
        </nav>
        <div class="av-header-actions">
            <button class="av-icon-button" id="searchOpen" type="button" aria-label="جستجو"><x-storefront.icon name="search" size="21" /></button>
            <a class="av-icon-button" href="{{ url('/account') }}" aria-label="حساب کاربری"><x-storefront.icon name="user" size="21" /></a>
            <a class="av-icon-button" href="{{ url('/wishlist') }}" aria-label="علاقه‌مندی‌ها"><x-storefront.icon name="heart" size="20" /></a>
            <a class="av-icon-button av-cart-trigger" href="{{ url('/cart') }}" aria-label="سبد خرید">
                <x-storefront.icon name="cart" size="21" />
                <span class="av-cart-count" id="cartCount">{{ \App\Support\Storefront\Display::digits($cartCount ?? 0) }}</span>
            </a>
            <button class="av-icon-button av-menu-toggle" id="menuToggle" type="button" aria-label="باز کردن منو" aria-controls="mobileNav" aria-expanded="false"><x-storefront.icon name="menu" size="22" /></button>
        </div>
    </div>
    <nav class="av-mobile-nav" id="mobileNav" aria-label="منوی موبایل">
        <a href="{{ url('/') }}">صفحه اصلی</a>
        <a href="{{ url('/shop') }}">فروشگاه</a>
        <a href="{{ url('/categories') }}">دسته‌بندی‌ها</a>
        <a href="{{ url('/offers') }}">پیشنهادها</a>
        <a href="{{ url('/blog') }}">مجله خانه</a>
        <a href="{{ url('/contact') }}">ارتباط با ما</a>
        <a href="{{ url('/account') }}">حساب کاربری</a>
    </nav>
</header>
