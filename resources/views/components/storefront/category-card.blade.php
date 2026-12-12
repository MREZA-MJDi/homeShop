@props(['category', 'index' => 1])
@php
    $name = data_get($category, 'name', 'دسته‌بندی');
    $slug = data_get($category, 'slug', '');
    $count = data_get($category, 'products_count');
    $icon = data_get($category, 'icon', 'kitchen');
    $href = data_get($category, 'url', url('/categories/'. $slug));
@endphp
<a class="av-category-card av-reveal" href="{{ $href }}">
    <span class="av-category-index">{{ strtr(sprintf('%02d', $index), '0123456789', '۰۱۲۳۴۵۶۷۸۹') }}</span>
    <div class="av-category-art"><x-storefront.icon :name="$icon" size="64" /></div>
    <strong>{{ $name }}</strong>
    @if(!is_null($count))<small>{{ number_format($count) }} محصول</small>@endif
    <span class="av-category-arrow"><x-storefront.icon name="arrow-left" size="13" /></span>
</a>
