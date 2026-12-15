<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#053f4a">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', \App\Models\StoreSetting::value('seo_title', 'رزهوم | انتخاب‌های سنجیده برای خانه'))</title>
    <meta name="description" content="@yield('meta_description', \App\Models\StoreSetting::value('seo_description', 'فروشگاه رزهوم؛ انتخاب‌های کاربردی و خوش‌ساخت برای خانه و آشپزخانه.'))">
    <meta name="robots" content="{{ \App\Models\StoreSetting::value('seo_index_enabled', '0') === '1' ? 'index,follow' : 'noindex,nofollow' }}">
    @stack('meta')
    @vite(['resources/css/storefront.css', 'resources/js/storefront.js'])
    @stack('styles')
</head>
<body class="av-storefront @yield('body_class')">
    <a class="av-skip-link" href="#mainContent">رفتن به محتوای اصلی</a>
    <div class="av-scroll-progress" id="scrollProgress" aria-hidden="true"></div>
    @include('storefront.partials.announcement')
    @php($isHome = View::hasSection('isHome'))
    @include('storefront.partials.header', ['isHome' => $isHome])
    @if(session('success'))<div class="av-container av-flash-container"><div class="av-alert av-alert--success" role="status"><x-storefront.icon name="check-circle" size="18"/>{{ session('success') }}</div></div>@endif
    @if(session('error'))<div class="av-container av-flash-container"><div class="av-alert av-alert--warning" role="alert"><x-storefront.icon name="warning" size="18"/>{{ session('error') }}</div></div>@endif
    <main id="mainContent">
        @yield('content')
    </main>
    @include('storefront.partials.footer')
    @include('storefront.partials.search-panel')
    @include('storefront.partials.toast')
    @include('storefront.partials.mobile-bottom-nav')
    @stack('scripts')
</body>
</html>
