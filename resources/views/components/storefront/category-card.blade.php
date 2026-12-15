@props(['category', 'index' => 1])
@php
    $name = data_get($category, 'name', 'دسته‌بندی');
    $slug = data_get($category, 'slug', '');
    $count = data_get($category, 'products_count');
    $icon = data_get($category, 'icon', 'kitchen');
    $image = data_get($category, 'image_url');
    $href = data_get($category, 'url', url('/categories/'. $slug));
@endphp
<a class="av-category-card" href="{{ $href }}">
    <span class="av-category-art" aria-hidden="true">@if($image)<img src="{{ $image }}" alt="" loading="lazy">@else<x-storefront.icon :name="$icon" size="64" />@endif</span>
    <strong>{{ $name }}</strong>
    @if(!is_null($count))<small>{{ \App\Support\Storefront\Display::digits($count) }} محصول</small>@endif
    <span class="av-category-arrow" aria-hidden="true"><x-storefront.icon name="arrow-left" size="16" /></span>
</a>
