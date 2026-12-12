<div class="av-search-panel" id="searchPanel" aria-hidden="true">
    <div class="av-search-box" role="dialog" aria-modal="true" aria-labelledby="searchTitle">
        <button class="av-close-search" id="searchClose" type="button" aria-label="بستن جستجو"><x-storefront.icon name="close" size="17" /></button>
        <form action="{{ url('/shop') }}" method="GET" id="searchForm">
            <label id="searchTitle" for="searchInput">دنبال چه چیزی برای خانه می‌گردی؟</label>
            <div class="av-search-field">
                <input id="searchInput" name="q" type="search" placeholder="نام محصول، برند یا دسته‌بندی را بنویس..." value="{{ request('q') }}" autocomplete="off">
                <button type="submit">جستجو</button>
            </div>
        </form>
        @if(!empty($popularSearches))
            <div class="av-search-suggestions"><small>جستجوهای پرطرفدار</small>@foreach($popularSearches as $term)<a href="{{ url('/shop?q='.urlencode($term)) }}">{{ $term }}</a>@endforeach</div>
        @endif
    </div>
</div>
