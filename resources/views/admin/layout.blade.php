<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'مدیریت رزهوم')</title>@vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased"><div class="min-h-screen md:flex">
<aside class="w-full border-b border-slate-200 bg-white p-4 md:sticky md:top-0 md:h-screen md:w-64 md:shrink-0 md:overflow-y-auto md:border-b-0 md:border-l md:p-5">
<a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
<span class="grid h-11 w-11 place-items-center rounded-xl bg-teal-800 text-white"><x-storefront.icon name="logo" size="25"/></span>
<span><strong class="block text-lg font-black tracking-tight">RezHome</strong><small class="text-xs text-slate-500">مرکز مدیریت فروشگاه</small></span>
</a>
<p class="mt-7 mb-2 px-3 text-[10px] font-bold tracking-widest text-slate-400">مدیریت فروشگاه</p>
<nav class="grid grid-cols-2 gap-1 text-sm sm:grid-cols-3 md:grid-cols-1">
<a class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('admin.dashboard') ? 'bg-teal-50 font-bold text-teal-900' : 'text-slate-600 hover:bg-teal-50 hover:text-teal-900' }}" href="{{ route('admin.dashboard') }}"><x-storefront.icon name="grid" size="18"/><span>نمای کلی</span></a>
<a class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('admin.products.*') ? 'bg-teal-50 font-bold text-teal-900' : 'text-slate-600 hover:bg-teal-50 hover:text-teal-900' }}" href="{{ route('admin.products.index') }}"><x-storefront.icon name="package" size="18"/><span>محصولات</span></a>
<a class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('admin.categories.*') ? 'bg-teal-50 font-bold text-teal-900' : 'text-slate-600 hover:bg-teal-50 hover:text-teal-900' }}" href="{{ route('admin.categories.index') }}"><x-storefront.icon name="kitchen" size="18"/><span>دسته‌بندی‌ها</span></a>
<a class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('admin.brands.*') ? 'bg-teal-50 font-bold text-teal-900' : 'text-slate-600 hover:bg-teal-50 hover:text-teal-900' }}" href="{{ route('admin.brands.index') }}"><x-storefront.icon name="box" size="18"/><span>برندها</span></a>
<a class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('admin.orders.*') ? 'bg-teal-50 font-bold text-teal-900' : 'text-slate-600 hover:bg-teal-50 hover:text-teal-900' }}" href="{{ route('admin.orders.index') }}"><x-storefront.icon name="receipt" size="18"/><span>سفارش‌ها</span></a>
<a class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('admin.customers.*') ? 'bg-teal-50 font-bold text-teal-900' : 'text-slate-600 hover:bg-teal-50 hover:text-teal-900' }}" href="{{ route('admin.customers.index') }}"><x-storefront.icon name="user" size="18"/><span>مشتریان</span></a>
</nav>
<p class="mt-6 mb-2 px-3 text-[10px] font-bold tracking-widest text-slate-400">محتوا و ارتباطات</p>
<nav class="grid grid-cols-2 gap-1 text-sm sm:grid-cols-3 md:grid-cols-1">
<a class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('admin.blog.*') ? 'bg-teal-50 font-bold text-teal-900' : 'text-slate-600 hover:bg-teal-50 hover:text-teal-900' }}" href="{{ route('admin.blog.index') }}"><x-storefront.icon name="edit" size="18"/><span>مجله و مقاله‌ها</span></a>
<a class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('admin.pages.*') ? 'bg-teal-50 font-bold text-teal-900' : 'text-slate-600 hover:bg-teal-50 hover:text-teal-900' }}" href="{{ route('admin.pages.index') }}"><x-storefront.icon name="list" size="18"/><span>صفحات سایت</span></a>
<a class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('admin.marketing.*') ? 'bg-teal-50 font-bold text-teal-900' : 'text-slate-600 hover:bg-teal-50 hover:text-teal-900' }}" href="{{ route('admin.marketing.sections.index') }}"><x-storefront.icon name="grid" size="18"/><span>محتوای صفحه اصلی</span></a>
<a class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('admin.callbacks.*') ? 'bg-teal-50 font-bold text-teal-900' : 'text-slate-600 hover:bg-teal-50 hover:text-teal-900' }}" href="{{ route('admin.callbacks.index') }}"><x-storefront.icon name="phone" size="18"/><span>درخواست‌های تماس</span></a>
</nav>
<div class="mt-6 border-t border-slate-100 pt-4">
<a class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-500 hover:bg-slate-100" href="{{ route('storefront.home') }}"><x-storefront.icon name="eye" size="18"/><span>مشاهده فروشگاه</span></a>
<form method="post" action="{{ route('logout') }}" class="mt-1">@csrf<button class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-right text-sm text-rose-700 hover:bg-rose-50"><x-storefront.icon name="logout" size="18"/><span>خروج از پنل</span></button></form>
</div>
</aside>
<main class="min-w-0 flex-1 p-4 md:p-8"><div class="mx-auto w-full max-w-[1440px]">
@if(session('success'))<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
@if($errors->any())<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800"><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</div></main></div></body></html>
