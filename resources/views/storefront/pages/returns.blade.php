@extends('layouts.storefront')
@section('title', 'رویه بازگشت کالا | رزهوم')
@section('content')
<section class="av-page-hero"><div class="av-container"><x-storefront.breadcrumb :items="[['label'=>'رویه بازگشت کالا']]"/><span class="av-page-kicker">خرید با اطمینان بیشتر</span><h1 class="av-page-title">رویه بازگشت و بررسی کالا</h1></div></section>
<section class="av-page-body"><div class="av-container"><div class="av-surface av-content-prose av-content-surface"><h2>ثبت درخواست</h2><p>برای بررسی درخواست بازگشت، شماره سفارش، محصول موردنظر و شرح مشکل را از طریق پشتیبانی ثبت کن.</p><h2>شرایط بررسی</h2><p>شرایط پذیرش کالا، مهلت ثبت درخواست و مدارک لازم باید مطابق سیاست نهایی فروشگاه و قوانین قابل اجرا تکمیل شود. این بخش محل درج جزئیات رسمی کسب‌وکار است.</p><h2>پیگیری درخواست</h2><p>پس از ثبت درخواست، وضعیت بررسی از طریق راه ارتباطی اعلام‌شده یا حساب کاربری اطلاع‌رسانی می‌شود.</p><a class="av-btn av-btn-primary" href="{{ url('/contact') }}">ارتباط با پشتیبانی</a></div></div></section>
@endsection
