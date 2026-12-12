<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'مدیریت رزهوم')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen md:flex">
        <aside class="w-full border-b border-slate-200 bg-white p-4 md:min-h-screen md:w-64 md:shrink-0 md:border-b-0 md:border-l md:p-5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-teal-800 text-sm font-black text-white">R</span>
                <span><strong class="block text-lg font-black tracking-tight">RezHome</strong><small class="text-xs text-slate-500">مرکز مدیریت فروشگاه</small></span>
            </a>
            <nav class="mt-6 grid grid-cols-2 gap-1 text-sm sm:grid-cols-3 md:grid-cols-1">
                <a class="rounded-xl px-3 py-2.5 hover:bg-teal-50 hover:text-teal-900" href="{{ route('admin.dashboard') }}">نمای کلی</a>
                <a class="rounded-xl px-3 py-2.5 hover:bg-teal-50 hover:text-teal-900" href="{{ route('admin.products.index') }}">محصولات</a>
                <a class="rounded-xl px-3 py-2.5 hover:bg-teal-50 hover:text-teal-900" href="{{ route('admin.categories.index') }}">دسته‌بندی‌ها</a>
                <a class="rounded-xl px-3 py-2.5 hover:bg-teal-50 hover:text-teal-900" href="{{ route('admin.orders.index') }}">سفارش‌ها</a>
                <a class="rounded-xl px-3 py-2.5 hover:bg-teal-50 hover:text-teal-900" href="{{ route('admin.marketing.sections.index') }}">محتوای صفحه اصلی</a>
                <a class="rounded-xl px-3 py-2.5 hover:bg-teal-50 hover:text-teal-900" href="{{ route('admin.callbacks.index') }}">درخواست‌های تماس</a>
                <a class="rounded-xl px-3 py-2.5 text-slate-500 hover:bg-slate-100" href="{{ route('storefront.home') }}">مشاهده فروشگاه</a>
            </nav>
            <form method="post" action="{{ route('logout') }}" class="mt-5 border-t border-slate-100 pt-4">
                @csrf
                <button class="w-full rounded-xl px-3 py-2.5 text-right text-sm text-rose-700 hover:bg-rose-50">خروج از پنل</button>
            </form>
        </aside>
        <main class="min-w-0 flex-1 p-4 md:p-8">
            <div class="mx-auto w-full max-w-[1440px]">
                @if(session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800">
                        <ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
