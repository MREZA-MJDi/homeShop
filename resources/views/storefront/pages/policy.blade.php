@extends('layouts.storefront')
@section('title', data_get($page,'title','سیاست‌های فروشگاه').' | رزهوم')
@section('content')
<section class="av-page-hero"><div class="av-container"><x-storefront.breadcrumb :items="[['label'=>data_get($page,'title','سیاست‌های فروشگاه')]]"/><span class="av-page-kicker">اطلاعات حقوقی و شفافیت</span><h1 class="av-page-title">{{ data_get($page,'title') }}</h1></div></section>
<section class="av-page-body"><div class="av-container"><article class="av-surface av-content-prose av-content-surface">{!! \App\Support\Storefront\HtmlSanitizer::clean(data_get($page,'body_html','')) !!}</article></div></section>
@endsection
