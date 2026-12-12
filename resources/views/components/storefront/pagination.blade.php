@props(['paginator'])
@if(is_object($paginator) && method_exists($paginator, 'hasPages') && $paginator->hasPages())
    <nav class="av-pagination" aria-label="صفحه‌بندی">
        @if($paginator->onFirstPage())<span class="is-disabled"><x-storefront.icon name="chevron-right" size="15" /></span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="صفحه قبل"><x-storefront.icon name="chevron-right" size="15" /></a>@endif
        @foreach($paginator->getUrlRange(max(1, $paginator->currentPage()-2), min($paginator->lastPage(), $paginator->currentPage()+2)) as $page => $url)
            @if($page === $paginator->currentPage())<span class="is-active" aria-current="page">{{ $page }}</span>@else<a href="{{ $url }}">{{ $page }}</a>@endif
        @endforeach
        @if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="صفحه بعد"><x-storefront.icon name="chevron-left" size="15" /></a>@else<span class="is-disabled"><x-storefront.icon name="chevron-left" size="15" /></span>@endif
    </nav>
@endif
