@php
    $nav = [
        ['label' => 'صفحه اصلی', 'url' => '/', 'match' => ''],
        ['label' => 'فروشگاه', 'url' => '/shop', 'match' => 'shop*'],
        ['label' => 'دسته‌بندی‌ها', 'url' => '/categories', 'match' => 'categories*'],
        ['label' => 'پیشنهادها', 'url' => '/offers', 'match' => 'offers*'],
        ['label' => 'مجله خانه', 'url' => '/blog', 'match' => 'blog*'],
        ['label' => 'ارتباط با ما', 'url' => '/contact', 'match' => 'contact*'],
    ];
@endphp
<header class="av-site-header" id="siteHeader">
    <div class="av-container av-header-inner">
        <a class="av-brand" href="{{ url('/') }}" aria-label="صفحه اصلی رزهوم شاپ">
            <span class="av-brand-mark"><x-storefront.icon name="logo" size="26" /></span>
            <span class="av-brand-name"><strong>{{ config('app.store_name', 'رزهوم شاپ') }}</strong><small>خانه، با سلیقه تو</small></span>
        </a>
        <nav class="av-main-nav" aria-label="ناوبری اصلی">
            @foreach($nav as $item)
                @php($active = $item['match'] === '' ? request()->is('/') : request()->is($item['match']))
                <a href="{{ url($item['url']) }}" @if($active) class="av-active" aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </nav>
        <div class="av-header-actions">
            <button class="av-search-trigger" id="searchOpen" type="button" aria-label="جستجو" aria-haspopup="dialog"><x-storefront.icon name="search" size="19" /><span>جستجوی محصول…</span></button>
            <a class="av-icon-button av-icon-button--desktop" href="{{ url('/account') }}" aria-label="حساب کاربری"><x-storefront.icon name="user" size="22" /></a>
            <a class="av-icon-button av-icon-button--desktop" href="{{ url('/wishlist') }}" aria-label="علاقه‌مندی‌ها"><x-storefront.icon name="heart" size="22" /></a>
            <a class="av-icon-button av-cart-trigger" href="{{ url('/cart') }}" aria-label="سبد خرید">
                <x-storefront.icon name="cart" size="22" />
                <span class="av-cart-count" id="cartCount">{{ \App\Support\Storefront\Display::digits($cartCount ?? 0) }}</span>
            </a>
            <button class="av-icon-button av-menu-toggle" id="menuToggle" type="button" aria-label="باز کردن منو" aria-controls="mobileNav" aria-expanded="false"><x-storefront.icon name="menu" size="24" /></button>
        </div>
    </div>
    <nav class="av-mobile-nav" id="mobileNav" aria-label="منوی موبایل">
        @foreach($nav as $item)<a href="{{ url($item['url']) }}">{{ $item['label'] }}</a>@endforeach
        <a href="{{ url('/account') }}">حساب کاربری</a>
    </nav>
</header>
