@extends('layouts.storefront')
@section('title', 'علاقه‌مندی‌ها | رزهوم')
@section('content')
<section class="av-page-hero"><div class="av-container"><x-storefront.breadcrumb :items="[['label'=>'علاقه‌مندی‌ها']]"/><span class="av-page-kicker">فهرست انتخاب‌های تو</span><h1 class="av-page-title">علاقه‌مندی‌ها</h1><p class="av-page-description">محصولاتی که برای بررسی دوباره نگه داشته‌ای، اینجا جمع شده‌اند.</p></div></section>
<section class="av-page-body"><div class="av-container">@if(!empty($products) && count($products))<div class="av-product-grid">@foreach($products as $product)<x-storefront.product-card :product="$product" :in-wishlist="true"/>@endforeach</div>@if(is_object($products ?? null) && method_exists($products, 'hasPages') && $products->hasPages())<x-storefront.pagination :paginator="$products"/>@endif @else<div class="av-surface"><x-storefront.empty-state title="هنوز محصولی ذخیره نکرده‌ای" description="با انتخاب قلب روی کارت محصولات، آن‌ها را به این فهرست اضافه کن." action="/shop" action-label="کشف محصولات" icon="heart"/></div>@endif</div></section>
@endsection
