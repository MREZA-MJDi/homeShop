<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'مدیریت فروشگاه')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="min-h-screen md:flex">
        <aside class="w-full border-l border-slate-200 bg-white p-5 md:min-h-screen md:w-64">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-black">مدیریت فروشگاه</a>
            <nav class="mt-8 grid gap-2 text-sm">
                <a class="rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('admin.dashboard') }}">نمای کلی</a>
                <a class="rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('admin.marketing.sections.index') }}">محتوای صفحه اصلی</a>
                <a class="rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('admin.callbacks.index') }}">درخواست‌های تماس</a>
                <a class="rounded-lg px-3 py-2 hover:bg-slate-100" href="{{ route('storefront.home') }}">مشاهده فروشگاه</a>
            </nav>
        </aside>
        <main class="min-w-0 flex-1 p-4 md:p-8">
            @if(session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-emerald-800">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-rose-800">
                    <ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
