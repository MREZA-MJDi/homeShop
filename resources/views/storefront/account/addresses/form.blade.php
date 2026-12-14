@extends('layouts.storefront')
@section('title', !empty($address) ? 'ویرایش نشانی | رزهوم' : 'افزودن نشانی | رزهوم')
@section('content')
<section class="av-page-hero"><div class="av-container"><x-storefront.breadcrumb :items="[['label'=>'حساب کاربری','url'=>url('/account')],['label'=>'نشانی‌ها','url'=>url('/account/addresses')],['label'=>!empty($address)?'ویرایش نشانی':'افزودن نشانی']]"/><span class="av-page-kicker">مدیریت نشانی</span><h1 class="av-page-title">{{ !empty($address) ? 'ویرایش نشانی' : 'ثبت نشانی جدید' }}</h1></div></section>
<section class="av-page-body"><div class="av-container av-account-layout">@include('storefront.account.partials.sidebar')<form class="av-surface av-checkout-section" method="POST" action="{{ !empty($address) ? url('/account/addresses/'.data_get($address,'id')) : url('/account/addresses') }}">@csrf @if(!empty($address))@method('PUT')@endif
    <div class="av-form-grid">
        <div class="av-field"><label class="av-label" for="title">عنوان نشانی</label><input class="av-input" id="title" name="title" value="{{ old('title',data_get($address,'title')) }}" placeholder="مثلاً خانه یا محل کار" required></div>
        <div class="av-field"><label class="av-label" for="recipient_name">نام گیرنده</label><input class="av-input" id="recipient_name" name="recipient_name" value="{{ old('recipient_name',data_get($address,'recipient_name')) }}" required></div>
        <div class="av-field"><label class="av-label" for="phone">شماره تماس</label><input class="av-input" id="phone" name="phone" value="{{ old('phone',data_get($address,'phone')) }}" inputmode="tel" required></div>
        <div class="av-field"><label class="av-label" for="postal_code">کد پستی</label><input class="av-input" id="postal_code" name="postal_code" value="{{ old('postal_code',data_get($address,'postal_code')) }}" inputmode="numeric" required></div>
        <div class="av-field"><label class="av-label" for="province">استان</label><select class="av-select" id="province" name="province" required><option value="">انتخاب استان</option>@foreach(($provinces ?? []) as $province)<option value="{{ $province }}" @selected(old('province',data_get($address,'province')) === $province)>{{ $province }}</option>@endforeach</select></div>
        <div class="av-field"><label class="av-label" for="city">شهر</label><input class="av-input" id="city" name="city" value="{{ old('city',data_get($address,'city')) }}" placeholder="نام شهر" required></div>
        <div class="av-field is-full"><label class="av-label" for="address">نشانی کامل</label><textarea class="av-textarea" id="address" name="address" required>{{ old('address',data_get($address,'address')) }}</textarea></div>
        <div class="av-field is-full"><label class="av-check"><input type="checkbox" name="is_default" value="1" @checked(old('is_default',data_get($address,'is_default',false)))>این نشانی به‌عنوان نشانی پیش‌فرض ذخیره شود.</label></div>
    </div>
    <div class="av-form-actions"><button class="av-btn av-btn-primary" type="submit">ذخیره نشانی</button><a class="av-btn av-btn-secondary" href="{{ url('/account/addresses') }}">انصراف</a></div>
</form></div></section>
@endsection
