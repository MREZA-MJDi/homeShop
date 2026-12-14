@extends('layouts.storefront')
@section('title', 'تکمیل سفارش | رزهوم')
@section('content')
<section class="av-page-hero"><div class="av-container"><x-storefront.breadcrumb :items="[['label'=>'سبد خرید','url'=>url('/cart')],['label'=>'تکمیل سفارش']]"/><span class="av-page-kicker">یک قدم تا نهایی‌شدن خرید</span><h1 class="av-page-title">تکمیل سفارش</h1><p class="av-page-description">اطلاعات گیرنده، روش ارسال و پرداخت را بررسی و تکمیل کن.</p></div></section>
<section class="av-page-body"><div class="av-container">
    <div class="av-checkout-steps"><div class="av-checkout-step is-active"><span>۱</span>اطلاعات ارسال</div><i class="av-checkout-step__line"></i><div class="av-checkout-step"><span>۲</span>پرداخت</div><i class="av-checkout-step__line"></i><div class="av-checkout-step"><span>۳</span>ثبت سفارش</div></div>
    <form action="{{ url('/checkout') }}" method="POST" id="checkoutForm">@csrf
        <div class="av-checkout-layout">
            <div class="av-surface">
                <section class="av-checkout-section">
                    <h2 class="av-checkout-section__head"><span><x-storefront.icon name="user" size="16"/></span>اطلاعات گیرنده</h2>
                    @if(isset($addresses) && count($addresses))<div class="av-form-grid">@foreach($addresses as $address)<label class="av-choice-card is-full"><input type="radio" name="address_id" value="{{ data_get($address,'id') }}" @checked($loop->first)><span><strong>{{ data_get($address,'title','آدرس من') }} · {{ data_get($address,'recipient_name') }}</strong><small>{{ data_get($address,'province') }}، {{ data_get($address,'city') }}، {{ data_get($address,'address') }} · {{ data_get($address,'postal_code') }}</small></span></label>@endforeach</div><a class="av-inline-link av-small" href="{{ url('/account/addresses') }}">مدیریت آدرس‌ها</a>@else
                    <div class="av-form-grid">
                        <div class="av-field"><label class="av-label" for="recipient_name">نام و نام خانوادگی</label><input class="av-input" id="recipient_name" name="recipient_name" value="{{ old('recipient_name') }}" autocomplete="name" required></div>
                        <div class="av-field"><label class="av-label" for="phone">شماره موبایل</label><input class="av-input" id="phone" name="phone" value="{{ old('phone') }}" inputmode="tel" autocomplete="tel" required></div>
                        <div class="av-field"><label class="av-label" for="province">استان</label><select class="av-select" id="province" name="province" required><option value="">انتخاب استان</option>@foreach(($provinces ?? []) as $province)<option value="{{ $province }}" @selected(old('province') === $province)>{{ $province }}</option>@endforeach</select></div>
                        <div class="av-field"><label class="av-label" for="city">شهر</label><input class="av-input" id="city" name="city" value="{{ old('city') }}" placeholder="نام شهر" required></div>
                        <div class="av-field is-full"><label class="av-label" for="address">نشانی کامل</label><textarea class="av-textarea" id="address" name="address" autocomplete="street-address" required>{{ old('address') }}</textarea></div>
                        <div class="av-field"><label class="av-label" for="postal_code">کد پستی</label><input class="av-input" id="postal_code" name="postal_code" inputmode="numeric" value="{{ old('postal_code') }}" required></div>
                        <div class="av-field"><label class="av-label" for="unit">پلاک و واحد</label><input class="av-input" id="unit" name="unit" value="{{ old('unit') }}"></div>
                    </div>@endif
                </section>
                <section class="av-checkout-section">
                    <h2 class="av-checkout-section__head"><span><x-storefront.icon name="truck" size="16"/></span>روش ارسال</h2>
                    <div class="av-form-grid">@forelse(($shippingMethods ?? []) as $method)<label class="av-choice-card"><input type="radio" name="shipping_method_id" value="{{ data_get($method,'id') }}" @checked($loop->first) required><span><strong>{{ data_get($method,'name') }}</strong><small>{{ data_get($method,'description') }} · {{ data_get($method,'price_label') }}</small></span></label>@empty<p class="av-muted av-small">هنوز روش ارسال فعال با تعرفه مشخص نشده است؛ فروشگاه باید ابتدا روش ارسال را تنظیم کند.</p>@endforelse</div>
                </section>
                <section class="av-checkout-section">
                    <h2 class="av-checkout-section__head"><span><x-storefront.icon name="credit-card" size="16"/></span>روش پرداخت</h2>
                    <div class="av-form-grid">@forelse(($paymentMethods ?? []) as $method)<label class="av-choice-card"><input type="radio" name="payment_method" value="{{ data_get($method,'key') }}" @checked($loop->first) required><span><strong>{{ data_get($method,'name') }}</strong><small>{{ data_get($method,'description') }}</small></span></label>@empty<p class="av-muted av-small">در حال حاضر روش پرداخت فعالی برای فروشگاه تعریف نشده است؛ لطفاً با پشتیبانی تماس بگیر.</p>@endforelse</div>
                </section>
                <section class="av-checkout-section"><label class="av-label" for="customer_note">توضیحات سفارش (اختیاری)</label><textarea class="av-textarea" id="customer_note" name="customer_note" placeholder="نکته‌ای درباره زمان یا نحوه تحویل داری؟">{{ old('customer_note') }}</textarea></section>
            </div>
            <aside class="av-summary av-surface">
                <div class="av-surface__head"><h2 class="av-surface__title">خلاصه نهایی</h2><a href="{{ url('/cart') }}" class="av-inline-link av-small">ویرایش سبد</a></div>
                <div class="av-summary__body">
                    @foreach(($cartItems ?? []) as $item)<div class="av-summary-line"><span>{{ data_get($item,'product.name',data_get($item,'name')) }} × {{ data_get($item,'quantity',1) }}</span><strong>{{ number_format(data_get($item,'line_total',0)) }}</strong></div>@endforeach
                    <hr class="av-divider">
                    <div class="av-summary-line"><span>جمع کالاها</span><strong>{{ number_format(data_get($cartSummary,'subtotal',0)) }} تومان</strong></div>
                    <div class="av-summary-line"><span>تخفیف</span><strong>{{ number_format(data_get($cartSummary,'discount',0)) }} تومان</strong></div>
                    <div class="av-summary-line"><span>ارسال</span><strong>{{ data_get($cartSummary,'shipping_label','محاسبه پس از انتخاب روش ارسال') }}</strong></div>
                    <div class="av-summary-total"><span>مبلغ نهایی</span><strong>{{ number_format(data_get($cartSummary,'total',data_get($cartSummary,'subtotal',0))) }} <small>تومان</small></strong></div>
                    @if(count($shippingMethods) && count($paymentMethods))<button class="av-btn av-btn-primary av-btn-block" type="submit">ثبت سفارش <x-storefront.icon name="arrow-left" size="16"/></button>@else<button class="av-btn av-btn-primary av-btn-block" type="button" disabled>ثبت سفارش پس از تنظیم روش ارسال و پرداخت فعال می‌شود</button>@endif
                    <p class="av-summary-note"><x-storefront.icon name="shield-check" size="16"/>با ثبت سفارش، شرایط خرید و حریم خصوصی را می‌پذیری.</p>
                </div>
            </aside>
        </div>
    </form>
</div></section>
@endsection
