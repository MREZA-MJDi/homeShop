@php
    $tabs = [
        ['label' => 'خانه', 'url' => '/', 'icon' => 'store', 'on' => request()->is('/')],
        ['label' => 'فروشگاه', 'url' => '/shop', 'icon' => 'grid', 'on' => request()->is('shop*', 'categories*', 'offers*', 'products*')],
        ['label' => 'علاقه‌مندی', 'url' => '/wishlist', 'icon' => 'heart', 'on' => request()->is('wishlist*')],
        ['label' => 'سبد خرید', 'url' => '/cart', 'icon' => 'cart', 'on' => request()->is('cart*', 'checkout*')],
        ['label' => 'حساب من', 'url' => '/account', 'icon' => 'user', 'on' => request()->is('account*', 'login', 'register')],
    ];
@endphp
<nav class="av-mobile-bottom-nav" aria-label="دسترسی سریع موبایل">
    @foreach($tabs as $tab)
        <a href="{{ url($tab['url']) }}" @if($tab['on']) aria-current="page" @endif><x-storefront.icon :name="$tab['icon']" size="22"/><span>{{ $tab['label'] }}</span></a>
    @endforeach
</nav>
