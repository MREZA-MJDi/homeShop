@extends('layouts.storefront')
@section('title', 'ثبت‌نام | رزهوم')
@section('content')
<section class="av-auth-wrap"><div class="av-auth-card av-surface">
    <a class="av-auth-brand" href="{{ url('/') }}"><span class="av-brand-mark"><x-storefront.icon name="rozhome" size="30"/></span><span class="av-brand-name"><strong>رزهوم</strong><small>خانه‌ای برای زندگی بهتر</small></span></a>
    <h1>ساخت حساب کاربری</h1><p>با ثبت‌نام، سفارش‌ها و انتخاب‌هایت را در یک جا مدیریت کن.</p>
    <form class="av-auth-form" action="{{ url('/register') }}" method="POST">@csrf
        <div class="av-field"><label class="av-label" for="name">نام و نام خانوادگی</label><input class="av-input" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>@error('name')<small class="av-field__error">{{ $message }}</small>@enderror</div>
        <div class="av-field"><label class="av-label" for="email">ایمیل (اختیاری)</label><input class="av-input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email">@error('email')<small class="av-field__error">{{ $message }}</small>@enderror</div>
        <div class="av-field"><label class="av-label" for="phone">شماره موبایل</label><input class="av-input" id="phone" name="phone" inputmode="tel" value="{{ old('phone') }}" autocomplete="tel" required>@error('phone')<small class="av-field__error">{{ $message }}</small>@enderror</div>
        <div class="av-field"><label class="av-label" for="password">رمز عبور</label><input class="av-input" id="password" name="password" type="password" autocomplete="new-password" required>@error('password')<small class="av-field__error">{{ $message }}</small>@enderror</div>
        <div class="av-field"><label class="av-label" for="password_confirmation">تکرار رمز عبور</label><input class="av-input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
        <label class="av-check"><input type="checkbox" required>شرایط استفاده و سیاست حفظ حریم خصوصی را می‌پذیرم.</label>
        <button class="av-btn av-btn-primary av-btn-block" type="submit">ساخت حساب کاربری</button>
    </form>
    <div class="av-auth-foot">قبلاً ثبت‌نام کرده‌ای؟ <a class="av-inline-link" href="{{ url('/login') }}">وارد شو</a></div>
</div></section>
@endsection
