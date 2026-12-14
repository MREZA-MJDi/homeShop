@extends('layouts.storefront')
@section('title', 'نتایج جستجو | رزهوم')
@section('content')
    @include('storefront.shop.listing', [
        'pageTitle' => 'نتایج جستجو',
        'pageKicker' => 'جستجو در فروشگاه',
        'pageDescription' => !empty($query) ? 'نتایج مرتبط با «'.$query.'»' : 'محصول موردنظرت را در میان دسته‌بندی‌ها و کالاهای فروشگاه پیدا کن.',
        'breadcrumbs' => [['label' => 'جستجو']],
    ])
@endsection
