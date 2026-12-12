@extends('layouts.storefront')
@section('title', 'فروشگاه لوازم خانه و آشپزخانه | آوند')
@section('content')
    @include('storefront.shop.listing', ['pageTitle' => 'فروشگاه آوند', 'pageKicker' => 'کاتالوگ محصولات', 'breadcrumbs' => [['label' => 'فروشگاه']]])
@endsection
