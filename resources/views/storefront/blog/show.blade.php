@extends('layouts.storefront')
@section('title', data_get($article,'seo_title') ?: data_get($article,'title').' | مجله رزهوم')
@section('meta_description', data_get($article,'seo_description') ?: data_get($article,'excerpt',''))
@section('content')
<section class="av-page-hero"><div class="av-container"><x-storefront.breadcrumb :items="[['label'=>'مجله خانه','url'=>url('/blog')],['label'=>data_get($article,'title')]]"/><span class="av-page-kicker">مجله خانه · {{ data_get($article,'published_at_label') }}</span><h1 class="av-page-title">{{ data_get($article,'title') }}</h1>@if(data_get($article,'excerpt'))<p class="av-page-description">{{ data_get($article,'excerpt') }}</p>@endif</div></section>
<section class="av-page-body"><div class="av-container"><article class="av-surface av-article-detail">@if(data_get($article,'cover_url'))<img class="av-article-detail__cover" src="{{ data_get($article,'cover_url') }}" alt="{{ data_get($article,'title') }}">@endif<div class="av-content-prose">{!! \App\Support\Storefront\HtmlSanitizer::clean(data_get($article,'body_html','')) !!}</div></article></div></section>
@endsection
