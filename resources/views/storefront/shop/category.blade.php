@extends('layouts.storefront')
@section('title', data_get($category, 'name', 'دسته‌بندی').' | رزهوم')
@section('content')
    @include('storefront.shop.listing', [
        'pageTitle' => data_get($category, 'name', 'دسته‌بندی محصولات'),
        'pageKicker' => 'دسته‌بندی محصولات',
        'pageDescription' => data_get($category, 'description', 'محصولات این دسته را بررسی و مقایسه کن.'),
        'breadcrumbs' => [['label' => 'فروشگاه', 'url' => url('/shop')], ['label' => data_get($category, 'name', 'دسته‌بندی')]],
    ])
@endsection
