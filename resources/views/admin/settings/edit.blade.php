@extends('admin.layout')
@section('title','تنظیمات فروشگاه و سئو')
@section('content')
<div class="admin-page-heading"><div><span class="admin-eyebrow">هویت و دیده‌شدن</span><h1>تنظیمات فروشگاه</h1><p>اطلاعات تماس، روش‌های پرداخت، نماد اعتماد و تنظیمات موتورهای جست‌وجو را مدیریت کن.</p></div></div>
<form method="post" action="{{ route('admin.settings.update') }}" class="grid gap-5">@csrf @method('PUT')
<section class="grid gap-4 border border-slate-200 bg-white p-6"><div><h2 class="text-lg font-black">اطلاعات عمومی و ارتباط</h2><p class="mt-1 text-xs text-slate-500">این اطلاعات در فوتر و صفحه تماس فروشگاه نمایش داده می‌شوند.</p></div>
<div class="grid gap-4 md:grid-cols-2">
<label class="grid gap-2 text-sm font-bold">شماره تماس<input name="contact_phone" value="{{ old('contact_phone',$settings['contact_phone'] ?? config('storefront.contact.phone')) }}" maxlength="40" class="border-slate-300 p-3 font-normal" dir="ltr"></label>
<label class="grid gap-2 text-sm font-bold">ایمیل پشتیبانی<input type="email" name="contact_email" value="{{ old('contact_email',$settings['contact_email'] ?? config('storefront.contact.email')) }}" maxlength="190" class="border-slate-300 p-3 font-normal" dir="ltr"></label>
<label class="grid gap-2 text-sm font-bold md:col-span-2">نشانی فروشگاه<textarea name="contact_address" rows="2" maxlength="500" class="border-slate-300 p-3 font-normal">{{ old('contact_address',$settings['contact_address'] ?? config('storefront.contact.address')) }}</textarea></label>
<label class="grid gap-2 text-sm font-bold">ساعات پاسخ‌گویی<input name="contact_hours" value="{{ old('contact_hours',$settings['contact_hours'] ?? config('storefront.contact.hours')) }}" maxlength="180" class="border-slate-300 p-3 font-normal"></label>
<label class="grid gap-2 text-sm font-bold">نشانی اینستاگرام<input name="instagram_url" value="{{ old('instagram_url',$settings['instagram_url'] ?? config('storefront.social.instagram')) }}" maxlength="255" class="border-slate-300 p-3 font-normal" dir="ltr" placeholder="https://instagram.com/..."></label>
<label class="grid gap-2 text-sm font-bold">نشانی تلگرام<input name="telegram_url" value="{{ old('telegram_url',$settings['telegram_url'] ?? config('storefront.social.telegram')) }}" maxlength="255" class="border-slate-300 p-3 font-normal" dir="ltr" placeholder="https://t.me/..."></label>
</div>
</section>
<section class="grid gap-4 border border-slate-200 bg-white p-6"><div><h2 class="text-lg font-black">روش‌های پرداخت فروشگاه</h2><p class="mt-1 text-xs text-slate-500">این گزینه‌ها فقط روش سفارش را فعال می‌کنند؛ به درگاه بانکی متصل نیستند و تراکنش آنلاین انجام نمی‌دهند.</p></div>
<label class="flex items-start gap-3"><input type="hidden" name="cod_enabled" value="0"><input type="checkbox" name="cod_enabled" value="1" @checked(old('cod_enabled',($settings['payment_cod_enabled'] ?? (config('storefront.payment_methods.0.enabled',true) ? '1' : '0')) === '1'))><span><strong class="text-sm">پرداخت هنگام تحویل</strong><small class="mt-1 block text-xs text-slate-500">مشتری وجه را هنگام دریافت کالا پرداخت می‌کند؛ در صورت پشتیبانی شرکت حمل‌ونقل و شهر مقصد.</small></span></label>
<div class="border-t border-slate-200 pt-4"><label class="flex items-start gap-3"><input type="hidden" name="manual_transfer_enabled" value="0"><input type="checkbox" name="manual_transfer_enabled" value="1" @checked(old('manual_transfer_enabled',($settings['payment_manual_transfer_enabled'] ?? (config('storefront.payment_methods.1.enabled',false) ? '1' : '0')) === '1'))><span><strong class="text-sm">واریز بانکی و تأیید دستی</strong><small class="mt-1 block text-xs text-slate-500">مشتری پس از ثبت سفارش طبق اطلاعات زیر واریز می‌کند؛ مدیر رسید را بررسی و وضعیت پرداخت را دستی ثبت می‌کند.</small></span></label>
<label class="mt-3 grid gap-2 text-sm font-bold">اطلاعات و دستورالعمل واریز<textarea name="manual_transfer_instructions" rows="4" maxlength="1600" class="border-slate-300 p-3 font-normal" placeholder="نام صاحب حساب، شماره شبا یا کارت، بانک و روش ارسال رسید">{{ old('manual_transfer_instructions',$settings['payment_manual_transfer_instructions'] ?? 'برای دریافت اطلاعات حساب و ثبت رسید، با پشتیبانی فروشگاه تماس بگیرید.') }}</textarea></label></div>
</section>
<section class="grid gap-4 border border-slate-200 bg-white p-6">
    <div>
        <h2 class="text-lg font-black">نماد اعتماد الکترونیکی</h2>
        <p class="mt-1 text-xs text-slate-500">پس از دریافت نماد از سامانه رسمی، شناسه و کد اختصاصی همان دامنه را اینجا ثبت کن. تصویر و لینک استعلام از دامنه رسمی اینماد ساخته می‌شود؛ کد HTML دلخواه اجرا نمی‌شود.</p>
    </div>
    <label class="flex items-start gap-3">
        <input type="hidden" name="enamad_enabled" value="0">
        <input type="checkbox" name="enamad_enabled" value="1" @checked(old('enamad_enabled',($settings['enamad_enabled'] ?? '0') === '1'))>
        <span><strong class="text-sm">نمایش نماد در فوتر فروشگاه</strong><small class="mt-1 block text-xs text-slate-500">فقط پس از ثبت شناسه و کد رسمی فعال کن.</small></span>
    </label>
    <div class="grid gap-4 md:grid-cols-2">
        <label class="grid gap-2 text-sm font-bold">شناسه نماد (ID)
            <input name="enamad_id" value="{{ old('enamad_id',$settings['enamad_id'] ?? '') }}" maxlength="32" inputmode="numeric" pattern="[0-9]{1,32}" class="border-slate-300 p-3 font-normal" dir="ltr" placeholder="شناسه عددی درج‌شده در پنل اینماد">
        </label>
        <label class="grid gap-2 text-sm font-bold">کد رسمی نماد (Code)
            <input name="enamad_code" value="{{ old('enamad_code',$settings['enamad_code'] ?? '') }}" maxlength="160" class="border-slate-300 p-3 font-normal" dir="ltr" placeholder="کد اختصاصی دریافتی از سامانه">
        </label>
    </div>
    <p class="text-xs text-slate-500">برای دریافت مجوز و کد اختصاصی، مالک کسب‌وکار باید فرایند احراز هویت و تأیید دامنه را در <a class="text-pink-700 underline" href="https://enamad.ir/" target="_blank" rel="noopener noreferrer">سامانه رسمی اینماد</a> تکمیل کند. این بخش صرفاً اتصال فنی نماد صادرشده را انجام می‌دهد.</p>
</section>
<section class="grid gap-4 border border-slate-200 bg-white p-6"><div><h2 class="text-lg font-black">اطلاعات SEO</h2><p class="mt-1 text-xs text-slate-500">این اطلاعات در صفحات عمومی و نتایج جست‌وجو استفاده می‌شوند.</p></div>
<label class="grid gap-2 text-sm font-bold">عنوان اصلی سایت<input name="seo_title" required maxlength="180" value="{{ old('seo_title',$settings['seo_title'] ?? 'رزهوم | انتخاب‌های سنجیده برای خانه') }}" class="border-slate-300 p-3 font-normal"></label>
<label class="grid gap-2 text-sm font-bold">توضیحات اصلی سایت<textarea name="seo_description" required maxlength="320" rows="3" class="border-slate-300 p-3 font-normal">{{ old('seo_description',$settings['seo_description'] ?? '') }}</textarea><small class="font-normal text-slate-500">حداکثر ۳۲۰ کاراکتر؛ توضیح واقعی و دقیق درباره فروشگاه بنویس.</small></label>
<label class="flex items-start gap-3 border-t border-slate-200 pt-4 text-sm"><input type="hidden" name="seo_index_enabled" value="0"><input type="checkbox" name="seo_index_enabled" value="1" @checked(old('seo_index_enabled',($settings['seo_index_enabled'] ?? '0') === '1'))><span><strong>اجازه ایندکس توسط موتورهای جست‌وجو</strong><small class="mt-1 block text-slate-500">با فعال‌کردن این گزینه، robots.txt اجازه خزش صفحات عمومی را می‌دهد و sitemap.xml منتشر می‌شود. فقط زمانی فعال کن که محصولات و محتوای واقعی آماده انتشار باشند.</small></span></label>
</section>
<div class="flex flex-wrap items-center justify-between gap-3 border border-slate-200 bg-white p-5"><div class="text-xs text-slate-500">وضعیت فعلی ایندکس: {{ ($settings['seo_index_enabled'] ?? '0') === '1' ? 'قابل ایندکس' : 'عدم ایندکس' }} · <a class="text-pink-700 underline" href="{{ route('storefront.robots') }}" target="_blank" rel="noopener">مشاهده robots.txt</a></div><button class="px-7 py-3 font-bold text-white" type="submit">ذخیره همه تنظیمات</button></div>
</form>
@endsection
