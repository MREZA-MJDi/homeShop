@extends('layouts.storefront')
@section('title', 'فروشگاه لوازم خانه و آشپزخانه | رزهوم')
@section('content')
    @include('storefront.shop.listing', ['pageTitle' => 'فروشگاه رزهوم', 'pageKicker' => 'کاتالوگ محصولات', 'breadcrumbs' => [['label' => 'فروشگاه']]])
@endsection
