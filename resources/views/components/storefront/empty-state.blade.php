@props(['title' => 'موردی برای نمایش وجود ندارد', 'description' => null, 'action' => null, 'actionLabel' => 'بازگشت به فروشگاه', 'icon' => 'package'])
<div {{ $attributes->class(['av-empty-state']) }}>
    <span class="av-empty-state__icon"><x-storefront.icon :name="$icon" size="30" /></span>
    <h2>{{ $title }}</h2>
    @if($description)<p>{{ $description }}</p>@endif
    @if($action)<a class="av-btn av-btn-primary" href="{{ $action }}">{{ $actionLabel }} <x-storefront.icon name="arrow-left" size="15" /></a>@endif
</div>
