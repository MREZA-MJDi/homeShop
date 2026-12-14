@extends('layouts.storefront')
@section('title', 'تنظیم رمز عبور جدید | رزهوم')
@section('content')
<section class="av-auth-wrap"><div class="av-auth-card av-surface">
    <a class="av-auth-brand" href="{{ url('/') }}"><span class="av-brand-mark"><x-storefront.icon name="rozhome" size="30"/></span><span class="av-brand-name"><strong>رزهوم</strong><small>خانه‌ای برای زندگی بهتر</small></span></a>
    <h1>تنظیم رمز عبور جدید</h1><p>برای امنیت حساب، یک رمز عبور تازه و غیرقابل حدس انتخاب کن.</p>
    <form class="av-auth-form" action="{{ url('/password/reset') }}" method="POST">@csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="av-field"><label class="av-label" for="email">ایمیل حساب</label><input class="av-input" id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email"></div>
        <div class="av-field"><label class="av-label" for="password">رمز عبور جدید</label><input class="av-input" id="password" name="password" type="password" required autocomplete="new-password"></div>
        <div class="av-field"><label class="av-label" for="password_confirmation">تکرار رمز عبور جدید</label><input class="av-input" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"></div>
        <button class="av-btn av-btn-primary av-btn-block" type="submit">ذخیره رمز جدید</button>
    </form>
</div></section>
@endsection
