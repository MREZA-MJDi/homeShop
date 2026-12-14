@extends('layouts.storefront')
@section('title', 'سبد خرید | رزهوم')
@section('content')
<section class="av-page-hero"><div class="av-container av-page-hero__inner"><div><x-storefront.breadcrumb :items="[['label'=>'سبد خرید']]"/><span class="av-page-kicker">پیش از ثبت سفارش</span><h1 class="av-page-title">سبد خرید شما</h1><p class="av-page-description">محصولات انتخاب‌شده را بررسی کن و در صورت نیاز تعداد آن‌ها را تغییر بده.</p></div><a href="{{ url('/shop') }}" class="av-btn av-btn-secondary">ادامه خرید <x-storefront.icon name="arrow-left" size="15"/></a></div></section>
<section class="av-page-body"><div class="av-container">
    @if(!empty($cartItems) && count($cartItems))
        <div class="av-cart-layout">
            <section class="av-surface av-cart-items" aria-label="اقلام سبد خرید">
                <div class="av-surface__head"><h2 class="av-surface__title">اقلام سبد خرید</h2><span class="av-muted av-small">{{ count($cartItems) }} ردیف کالا</span></div>
                @foreach($cartItems as $item)
                    @php
                        $product = data_get($item,'product') ?? $item;
                        $quantity = (int)data_get($item,'quantity',1);
                        $unitPrice = (float)data_get($item,'unit_price',data_get($product,'price',0));
                        $itemId = data_get($item,'id');
                    @endphp
                    <article class="av-cart-row" data-cart-line data-unit-price="{{ $unitPrice }}">
                        <a class="av-cart-row__image" href="{{ data_get($product,'url',url('/products/'.data_get($product,'slug'))) }}">@if(data_get($product,'image_url'))<img src="{{ data_get($product,'image_url') }}" alt="{{ data_get($product,'name') }}" loading="lazy">@else<x-storefront.icon name="package" size="35"/>@endif</a>
                        <div><h3 class="av-cart-row__title"><a href="{{ data_get($product,'url',url('/products/'.data_get($product,'slug'))) }}">{{ data_get($product,'name','محصول') }}</a></h3><div class="av-cart-row__meta">{{ data_get($product,'variant_label',data_get($product,'sku','')) }}</div><div class="av-cart-row__price"><span data-line-total>{{ number_format($unitPrice * $quantity) }}</span> تومان</div></div>
                        <div class="av-cart-row__actions">
                            <form action="{{ url('/cart/items/'.$itemId) }}" method="POST" data-cart-update-form>@csrf @method('PATCH')<input type="hidden" name="item_id" value="{{ $itemId }}"><x-storefront.quantity name="quantity" :value="$quantity" :max="data_get($product,'stock')" /></form>
                            <form action="{{ url('/cart/items/'.$itemId) }}" method="POST">@csrf @method('DELETE')<button class="av-remove-link" type="submit"><x-storefront.icon name="trash" size="14"/> حذف کالا</button></form>
                        </div>
                    </article>
                @endforeach
            </section>
            <aside class="av-summary av-surface">
                <div class="av-surface__head"><h2 class="av-surface__title">خلاصه سفارش</h2></div>
                <div class="av-summary__body">
                    <div class="av-summary-line"><span>جمع کالاها</span><strong data-cart-subtotal>{{ number_format(data_get($cartSummary,'subtotal',0)) }} تومان</strong></div>
                    <div class="av-summary-line"><span>تخفیف</span><strong data-cart-discount>{{ number_format(data_get($cartSummary,'discount',0)) }} تومان</strong></div>
                    <div class="av-summary-line"><span>هزینه ارسال</span><strong>{{ data_get($cartSummary,'shipping_label','در مرحله بعد محاسبه می‌شود') }}</strong></div>
                    <div class="av-summary-total"><span>مبلغ قابل پرداخت</span><strong data-cart-total>{{ number_format(data_get($cartSummary,'total',data_get($cartSummary,'subtotal',0))) }} <small>تومان</small></strong></div>
                    <form class="av-coupon" action="{{ url('/cart/coupon') }}" method="POST">@csrf<input class="av-input" type="text" name="coupon_code" placeholder="کد تخفیف داری؟" value="{{ old('coupon_code') }}"><button type="submit">اعمال کد</button></form>
                    @error('coupon_code')<small class="av-field__error">{{ $message }}</small>@enderror
                    <a class="av-btn av-btn-primary av-btn-block" href="{{ url('/checkout') }}">ادامه و ثبت سفارش <x-storefront.icon name="arrow-left" size="16"/></a>
                    <div class="av-summary-note"><x-storefront.icon name="shield-check" size="16"/>اطلاعات نهایی سفارش پیش از پرداخت نمایش داده می‌شود.</div>
                </div>
            </aside>
        </div>
    @else
        <div class="av-surface"><x-storefront.empty-state title="سبد خریدت هنوز خالی است" description="برای شروع، محصولات موردنیازت را از فروشگاه انتخاب کن. هر زمان آماده بودی، می‌توانی سفارش را نهایی کنی." action="/shop" action-label="رفتن به فروشگاه" icon="cart"/></div>
    @endif
</div></section>
@endsection
