@extends('layouts.storefront')
@section('title', data_get($page,'seo_title') ?: data_get($page,'title','اطلاعات فروشگاه').' | رزهوم')
@section('meta_description', data_get($page,'seo_description') ?: data_get($page,'excerpt',''))
@section('content')
<section class="av-page-hero"><div class="av-container"><x-storefront.breadcrumb :items="[['label'=>data_get($page,'title','اطلاعات فروشگاه')]]"/><span class="av-page-kicker">رزهوم، انتخاب‌های سنجیده برای خانه</span><h1 class="av-page-title">{{ data_get($page,'title') }}</h1>@if(data_get($page,'excerpt'))<p class="av-page-description">{{ data_get($page,'excerpt') }}</p>@endif</div></section>
<section class="av-page-body"><div class="av-container"><article class="av-surface av-content-prose av-content-surface">{!! \App\Support\Storefront\HtmlSanitizer::clean(data_get($page,'body_html','')) !!}</article></div></section>
@endsection
