@extends('layouts.storefront')
@section('title', data_get($page,'title','سیاست‌های فروشگاه').' | آوند')
@section('content')
<section class="av-page-hero"><div class="av-container"><x-storefront.breadcrumb :items="[['label'=>data_get($page,'title','سیاست‌های فروشگاه')]]"/><span class="av-page-kicker">اطلاعات حقوقی و شفافیت</span><h1 class="av-page-title">{{ data_get($page,'title') }}</h1></div></section>
<section class="av-page-body"><div class="av-container"><article class="av-surface av-content-prose av-content-surface">{!! data_get($page,'body_html','') !!}</article></div></section>
@endsection
