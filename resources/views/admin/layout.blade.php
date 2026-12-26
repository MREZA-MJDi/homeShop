<!doctype html>
<html lang="fa-IR" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#17141a">
    <title>@yield('title', 'مدیریت رزهوم شاپ')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="admin-body min-h-screen text-slate-900">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand"><span class="admin-brand-mark">R</span><span><strong>رزهوم شاپ</strong><small>مرکز مدیریت فروشگاه</small></span></a>
        <div class="admin-sidebar-caption">مدیریت فروشگاه</div>
        <nav class="admin-nav" aria-label="منوی مدیریت">
            <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span> نمای کلی</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}" href="{{ route('admin.products.index') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v9"/></svg></span> محصولات</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}" href="{{ route('admin.categories.index') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 13h8M8 17h5"/></svg></span> دسته‌بندی‌ها</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.brands.*') ? 'is-active' : '' }}" href="{{ route('admin.brands.index') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v18M3 12h18M5.6 5.6l12.8 12.8m0-12.8L5.6 18.4"/><circle cx="12" cy="12" r="3"/></svg></span> برندها</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" href="{{ route('admin.orders.index') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span> سفارش‌ها</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.customers.*') ? 'is-active' : '' }}" href="{{ route('admin.customers.index') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.7-3.5 3.1-5.3 7-5.3s6.3 1.8 7 5.3"/></svg></span> مشتریان</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.coupons.*') ? 'is-active' : '' }}" href="{{ route('admin.coupons.index') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="7" cy="7" r="2"/><circle cx="17" cy="17" r="2"/><path d="m6 18 12-12"/></svg></span> کدهای تخفیف</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.shipping.*') ? 'is-active' : '' }}" href="{{ route('admin.shipping.index') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7h12l3 4h3v7H3z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg></span> روش‌های ارسال</a>
            <div class="admin-nav-divider">محتوا و ارتباط</div>
            <a class="admin-nav-link {{ request()->routeIs('admin.blog.*') ? 'is-active' : '' }}" href="{{ route('admin.blog.index') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5"/></svg></span> مجله و مقاله‌ها</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.pages.*') ? 'is-active' : '' }}" href="{{ route('admin.pages.index') }}"><span>▤</span> صفحات سایت</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.marketing.*') ? 'is-active' : '' }}" href="{{ route('admin.marketing.sections.index') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 2 2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2z"/></svg></span> محتوای صفحه اصلی</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.callbacks.*') ? 'is-active' : '' }}" href="{{ route('admin.callbacks.index') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 3h3l2 5-2 2a15 15 0 0 0 4 4l2-2 5 2v3c0 1.1-.9 2-2 2C10 19 5 14 5 5c0-1.1.9-2 2-2Z"/></svg></span> درخواست‌های تماس</a>
            <a class="admin-nav-link {{ request()->routeIs('admin.testimonials.*') ? 'is-active' : '' }}" href="{{ route('admin.testimonials.index') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/></svg></span> دیدگاه مشتریان</a>
            <div class="admin-nav-divider">تنظیمات فروشگاه</div>
            <a class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}" href="{{ route('admin.settings.edit') }}"><span class="admin-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.7-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 2Z"/></svg></span> تنظیمات و سئو</a>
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

        <main class="admin-main" data-admin-module="{{ explode('.', request()->route()?->getName() ?? 'admin.dashboard')[1] ?? 'dashboard' }}">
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
