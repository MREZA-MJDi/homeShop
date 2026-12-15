<!doctype html>
<html lang="fa-IR" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#073b3d">
    <title>@yield('title', 'مدیریت رزهوم شاپ')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="admin-body min-h-screen text-slate-900">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand"><span class="admin-brand-mark">R</span><span><strong>رزهوم شاپ</strong><small>مرکز مدیریت فروشگاه</small></span></a>
        <div class="admin-sidebar-caption">مدیریت فروشگاه</div>
        <nav class="admin-nav" aria-label="منوی مدیریت">
            <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}"><span>▦</span> نمای کلی</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}" href="{{ route('admin.products.index') }}"><span>▣</span> محصولات</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}" href="{{ route('admin.categories.index') }}"><span>▤</span> دسته‌بندی‌ها</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.brands.*') ? 'is-active' : '' }}" href="{{ route('admin.brands.index') }}"><span>✳</span> برندها</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" href="{{ route('admin.orders.index') }}"><span>◷</span> سفارش‌ها</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.customers.*') ? 'is-active' : '' }}" href="{{ route('admin.customers.index') }}"><span>♙</span> مشتریان</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.coupons.*') ? 'is-active' : '' }}" href="{{ route('admin.coupons.index') }}"><span>%</span> کدهای تخفیف</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.shipping.*') ? 'is-active' : '' }}" href="{{ route('admin.shipping.index') }}"><span>↗</span> روش‌های ارسال</a>
            <div class="admin-nav-divider">محتوا و ارتباط</div>
            <a class="admin-nav-link {{ request()->routeIs('admin.blog.*') ? 'is-active' : '' }}" href="{{ route('admin.blog.index') }}"><span>▧</span> مجله و مقاله‌ها</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.pages.*') ? 'is-active' : '' }}" href="{{ route('admin.pages.index') }}"><span>▤</span> صفحات سایت</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.marketing.*') ? 'is-active' : '' }}" href="{{ route('admin.marketing.sections.index') }}"><span>✦</span> محتوای صفحه اصلی</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.callbacks.*') ? 'is-active' : '' }}" href="{{ route('admin.callbacks.index') }}"><span>☎</span> درخواست‌های تماس</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.testimonials.*') ? 'is-active' : '' }}" href="{{ route('admin.testimonials.index') }}"><span>★</span> دیدگاه مشتریان</a>
            <div class="admin-nav-divider">تنظیمات فروشگاه</div>
            <a class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}" href="{{ route('admin.settings.edit') }}"><span>⚙</span> تنظیمات و سئو</a>
        </nav>
        <div class="admin-sidebar-foot"><a href="{{ route('storefront.home') }}">↗ مشاهده فروشگاه</a><span>Rozhome Shop · مدیریت</span></div>
    </aside>

    <div class="admin-workspace">
        <header class="admin-topbar">
            <div class="admin-topbar-title"><span class="admin-live-dot"></span><div><small>پنل مدیریت رزهوم شاپ</small><strong>@yield('title', 'داشبورد فروشگاه')</strong></div></div>
            <div class="admin-topbar-actions">
                <span class="admin-user-email">{{ auth()->user()?->email }}</span>
                <a href="{{ route('storefront.home') }}" class="admin-store-link">فروشگاه</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="admin-logout" type="submit">خروج</button></form>
            </div>
        </header>

        <details class="admin-mobile-menu">
            <summary>باز کردن منوی مدیریت <span>⌄</span></summary>
            <nav>
                <a href="{{ route('admin.dashboard') }}">نمای کلی</a><a href="{{ route('admin.products.index') }}">محصولات</a>
                <a href="{{ route('admin.categories.index') }}">دسته‌بندی‌ها</a><a href="{{ route('admin.brands.index') }}">برندها</a>
                <a href="{{ route('admin.orders.index') }}">سفارش‌ها</a><a href="{{ route('admin.customers.index') }}">مشتریان</a><a href="{{ route('admin.coupons.index') }}">کدهای تخفیف</a><a href="{{ route('admin.shipping.index') }}">روش‌های ارسال</a>
                <a href="{{ route('admin.blog.index') }}">مجله</a><a href="{{ route('admin.pages.index') }}">صفحات سایت</a>
                <a href="{{ route('admin.marketing.sections.index') }}">محتوای صفحه اصلی</a><a href="{{ route('admin.callbacks.index') }}">درخواست‌های تماس</a><a href="{{ route('admin.testimonials.index') }}">دیدگاه مشتریان</a><a href="{{ route('admin.settings.edit') }}">تنظیمات و سئو</a>
            </nav>
        </details>

        <main class="admin-main">
            @if(session('success'))<div class="admin-alert admin-alert--success"><span>✓</span>{{ session('success') }}</div>@endif
            @if($errors->any())<div class="admin-alert admin-alert--error"><span>!</span><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </main>
        <footer class="admin-footer"><span>Rozhome Shop</span><span>مدیریت فروشگاه · زمان‌ها به تقویم شمسی</span></footer>
    </div>
</div>
    @stack('scripts')
</body>
</html>
