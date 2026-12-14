@extends('layouts.storefront')
@section('title', 'سفارش ثبت شد | رزهوم')
@section('content')
<section class="av-page-body"><div class="av-container"><div class="av-surface av-order-success-surface"><div class="av-empty-state"><span class="av-empty-state__icon"><x-storefront.icon name="check-circle" size="32"/></span><h1>سفارش شما ثبت شد</h1><p>سفارش با شماره <strong>{{ $orderNumber ?? '—' }}</strong> ثبت شده است. وضعیت و جزئیات آن را می‌توانی از حساب کاربری پیگیری کنی.</p>
@if(($order->payment_method ?? null) === 'manual_transfer' && filled($order->payment_instructions))
<div class="av-surface av-payment-instructions"><h2>اطلاعات واریز بانکی</h2><p>{{ $order->payment_instructions }}</p><small>پس از واریز، رسید را طبق دستورالعمل فروشگاه برای پشتیبانی ارسال کن. وضعیت پرداخت پس از بررسی مدیر به‌روزرسانی می‌شود.</small></div>
@endif<div class="av-hero-actions"><a class="av-btn av-btn-primary" href="{{ url('/account/orders') }}">پیگیری سفارش</a><a class="av-btn av-btn-secondary" href="{{ url('/shop') }}">بازگشت به فروشگاه</a></div></div></div></div></section>
@endsection
