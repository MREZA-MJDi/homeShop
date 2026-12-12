@props(['eyebrow' => null, 'title', 'description' => null, 'link' => null, 'linkLabel' => null])
<div {{ $attributes->class(['av-section-head', 'av-reveal']) }}>
    <div>
        @if($eyebrow)<span class="av-section-kicker">{{ $eyebrow }}</span>@endif
        <h2 class="av-section-title">{{ $title }}</h2>
        @if($description)<p class="av-section-subtitle">{{ $description }}</p>@endif
    </div>
    @if($link && $linkLabel)
        <a class="av-text-link" href="{{ $link }}">{{ $linkLabel }} <x-storefront.icon name="arrow-left" size="15" /></a>
    @endif
</div>
