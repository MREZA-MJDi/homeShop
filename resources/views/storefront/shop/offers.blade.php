@extends('layouts.storefront')
@section('title', 'پیشنهادهای ویژه | رزهوم')
@section('content')
<section class="av-page-hero"><div class="av-container"><x-storefront.breadcrumb :items="[['label'=>'پیشنهادهای ویژه']]"/><span class="av-page-kicker">انتخاب‌های منتخب</span><h1 class="av-page-title">پیشنهادهای ویژه رزهوم</h1><p class="av-page-description">محصولات دارای پیشنهاد و تخفیف فعال را در این صفحه دنبال کن.</p></div></section>
<section class="av-page-body"><div class="av-container">@if(!empty($products) && count($products))<div class="av-product-grid">@foreach($products as $product)<x-storefront.product-card :product="$product"/>@endforeach</div>@if(is_object($products ?? null) && method_exists($products, 'hasPages') && $products->hasPages())<x-storefront.pagination :paginator="$products"/>@endif @else<div class="av-surface"><x-storefront.empty-state title="در حال حاضر پیشنهاد فعالی وجود ندارد" description="بعداً دوباره سر بزن؛ پیشنهادهای جدید در همین صفحه نمایش داده می‌شوند." action="/shop" action-label="مشاهده همه محصولات" icon="gift"/></div>@endif</div></section>
@endsection
