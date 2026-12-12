@props(['items' => []])
<nav class="av-breadcrumb" aria-label="مسیر صفحه">
    <a href="{{ url('/') }}">خانه</a>
    @foreach($items as $item)
        <x-storefront.icon name="chevron-left" size="12" />
        @if(!empty($item['url']))<a href="{{ $item['url'] }}">{{ $item['label'] }}</a>@else<span aria-current="page">{{ $item['label'] }}</span>@endif
    @endforeach
</nav>
