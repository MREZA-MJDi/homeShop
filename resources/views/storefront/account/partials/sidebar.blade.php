<aside class="av-account-nav av-surface">
    <div class="av-account-user"><span class="av-account-avatar">{{ mb_substr(data_get($user,'name','م'),0,1) }}</span><span><strong>{{ data_get($user,'name','مشتری رزهوم') }}</strong><small>{{ data_get($user,'phone',data_get($user,'email','')) }}</small></span></div>
    <nav class="av-account-links" aria-label="منوی حساب کاربری">
        <a href="{{ url('/account') }}" @class(['is-active' => request()->is('account')])><x-storefront.icon name="user" size="17"/>نمای کلی حساب</a>
        <a href="{{ url('/account/orders') }}" @class(['is-active' => request()->is('account/orders*')])><x-storefront.icon name="receipt" size="17"/>سفارش‌های من</a>
        <a href="{{ url('/account/addresses') }}" @class(['is-active' => request()->is('account/addresses*')])><x-storefront.icon name="map-pin" size="17"/>نشانی‌ها</a>
        <a href="{{ url('/wishlist') }}"><x-storefront.icon name="heart" size="17"/>علاقه‌مندی‌ها</a>
        <a href="{{ url('/account/profile') }}" @class(['is-active' => request()->is('account/profile*')])><x-storefront.icon name="edit" size="17"/>اطلاعات حساب</a>
        <form action="{{ url('/logout') }}" method="POST">@csrf<button type="submit"><x-storefront.icon name="logout" size="17"/>خروج از حساب</button></form>
    </nav>
</aside>
