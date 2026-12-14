@extends('layouts.storefront')
@section('title', 'ورود به حساب کاربری | رزهوم')
@section('content')
<section class="av-auth-wrap"><div class="av-auth-card av-surface">
    <a class="av-auth-brand" href="{{ url('/') }}"><span class="av-brand-mark"><x-storefront.icon name="rozhome" size="30"/></span><span class="av-brand-name"><strong>رزهوم</strong><small>خانه، با سلیقه تو</small></span></a>
    <h1>خوش برگشتی</h1><p>برای مشاهده سفارش‌ها و ادامه خرید، وارد حساب کاربری خودت شو.</p>
    <form class="av-auth-form" action="{{ url('/login') }}" method="POST">@csrf
        <div class="av-field"><label class="av-label" for="login">شماره موبایل یا ایمیل</label><input class="av-input" id="login" name="login" value="{{ old('login') }}" autocomplete="username" required autofocus>@error('login')<small class="av-field__error">{{ $message }}</small>@enderror</div>
        <div class="av-field"><label class="av-label" for="password">رمز عبور</label><div class="av-password-field"><input class="av-input" id="password" name="password" type="password" autocomplete="current-password" required><button type="button" data-password-toggle="password" aria-label="نمایش رمز عبور"><x-storefront.icon name="eye" size="17"/></button></div>@error('password')<small class="av-field__error">{{ $message }}</small>@enderror</div>
        <div class="av-auth-options"><label class="av-check"><input type="checkbox" name="remember" value="1">مرا به خاطر بسپار</label><a class="av-inline-link av-small" href="{{ url('/password/forgot') }}">رمز عبور را فراموش کرده‌ام</a></div>
        <button class="av-btn av-btn-primary av-btn-block" type="submit">ورود به حساب</button>
    </form>
    <p class="av-auth-admin-note">مدیر فروشگاه هم از همین فرم وارد می‌شود؛ دسترسی پنل مدیریت فقط برای حساب‌های مجاز فعال است.</p>
    <div class="av-auth-foot">حساب کاربری نداری؟ <a class="av-inline-link" href="{{ url('/register') }}">ثبت‌نام کن</a></div>
</div></section>
@endsection
