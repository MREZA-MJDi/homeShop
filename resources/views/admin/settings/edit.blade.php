@extends('admin.layout')
@section('title','تنظیمات فروشگاه و سئو')
@section('content')
<div class="admin-page-heading"><div><span class="admin-eyebrow">هویت و دیده‌شدن</span><h1>تنظیمات فروشگاه</h1><p>عنوان موتور جست‌وجو، توضیحات و اجازه ایندکس سایت را کنترل کن.</p></div></div>
<form method="post" action="{{ route('admin.settings.update') }}" class="grid gap-5 border border-slate-200 bg-white p-6">@csrf @method('PUT')
<section class="grid gap-4"><div><h2 class="font-black text-lg">اطلاعات SEO</h2><p class="mt-1 text-xs text-slate-500">این اطلاعات در صفحات عمومی و نتایج جست‌وجو استفاده می‌شوند.</p></div>
<label class="grid gap-2 text-sm font-bold">عنوان اصلی سایت<input name="seo_title" required maxlength="180" value="{{ old('seo_title',$settings['seo_title'] ?? 'رزهوم | انتخاب‌های سنجیده برای خانه') }}" class="border-slate-300 p-3 font-normal"></label>
<label class="grid gap-2 text-sm font-bold">توضیحات اصلی سایت<textarea name="seo_description" required maxlength="320" rows="3" class="border-slate-300 p-3 font-normal">{{ old('seo_description',$settings['seo_description'] ?? '') }}</textarea><small class="font-normal text-slate-500">حداکثر ۳۲۰ کاراکتر؛ توضیح واقعی و دقیق درباره فروشگاه بنویس.</small></label>
</section>
<section class="border-t border-slate-200 pt-5"><label class="flex items-start gap-3 text-sm"><input type="checkbox" name="seo_index_enabled" value="1" @checked(old('seo_index_enabled',($settings['seo_index_enabled'] ?? '0') === '1'))><span><strong>اجازه ایندکس توسط موتورهای جست‌وجو</strong><small class="mt-1 block text-slate-500">با فعال‌کردن این گزینه، robots.txt اجازه خزش صفحات عمومی را می‌دهد و sitemap.xml منتشر می‌شود. فقط زمانی فعال کن که محصولات و محتوای واقعی آماده انتشار باشند.</small></span></label></section>
<div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-5"><div class="text-xs text-slate-500">وضعیت فعلی: {{ ($settings['seo_index_enabled'] ?? '0') === '1' ? 'قابل ایندکس' : 'عدم ایندکس' }} · <a class="text-teal-800 underline" href="{{ route('storefront.robots') }}" target="_blank" rel="noopener">مشاهده robots.txt</a></div><button class="bg-teal-800 px-7 py-3 font-bold text-white">ذخیره تنظیمات</button></div>
</form>
@endsection
