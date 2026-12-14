@extends('layouts.storefront')
@section('title', 'روش‌های ارسال | رزهوم')
@section('content')
<section class="av-page-hero"><div class="av-container"><x-storefront.breadcrumb :items="[['label'=>'روش‌های ارسال']]"/><span class="av-page-kicker">از انبار تا خانه شما</span><h1 class="av-page-title">روش‌های ارسال و تحویل</h1><p class="av-page-description">اطلاعات ارسال و زمان تحویل بر اساس مقصد و روش انتخابی در مرحله تسویه‌حساب نمایش داده می‌شود.</p></div></section>
<section class="av-page-body"><div class="av-container"><div class="av-surface av-content-prose av-content-surface"><h2>ثبت و آماده‌سازی سفارش</h2><p>پس از نهایی شدن سفارش و تأیید پرداخت، وضعیت آماده‌سازی از طریق حساب کاربری قابل پیگیری خواهد بود.</p><h2>هزینه و زمان ارسال</h2><p>هزینه و بازه تقریبی تحویل با توجه به شهر مقصد، وزن و ابعاد سفارش و روش ارسال انتخاب‌شده محاسبه می‌شود و پیش از پرداخت به شما نمایش داده خواهد شد.</p><h2>پیگیری مرسوله</h2><p>در صورت ثبت کد رهگیری، اطلاعات آن در جزئیات سفارش قرار می‌گیرد.</p><p>برای پرسش‌های بیشتر می‌توانی از <a class="av-inline-link" href="{{ url('/contact') }}">صفحه تماس با ما</a> استفاده کنی.</p></div></div></section>
@endsection
