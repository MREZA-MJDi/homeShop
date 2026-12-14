<section class="rz-home-hero" id="home" aria-label="معرفی فروشگاه">
    <div class="rz-home-hero__copy">
        <span class="rz-home-hero__kicker">اشیای خانه، با نگاه دقیق‌تر</span>
        <h1 class="rz-home-hero__title">خانه از انتخاب‌های کوچک ساخته می‌شود.<em>انتخابی که می‌ماند.</em></h1>
        <p class="rz-home-hero__description">از ابزارهای آشپزی تا ظروف پذیرایی و جزئیات دکور؛ مجموعه‌ای سنجیده از وسایلی که زیبایی را با کارایی روزمره همراه می‌کنند.</p>
        <div class="rz-home-hero__actions">
            <a class="av-btn av-btn-primary" href="{{ route('storefront.shop.index') }}">ورود به مجموعه <x-storefront.icon name="arrow-left" size="16" /></a>
            <a class="av-btn av-btn-ghost" href="{{ route('storefront.categories.index') }}">مرور دسته‌ها</a>
        </div>
        <span class="rz-home-hero__index">REZHOME — OBJECTS FOR EVERYDAY LIVING / 01</span>
    </div>
    <div class="rz-home-hero__visual">
        <img data-hero-image src="{{ Vite::asset('resources/images/storefront/hero-kitchen.webp') }}" alt="چیدمان منتخب ظروف و ابزار آشپزخانه برای خانه" fetchpriority="high">
        <div class="rz-home-hero__visual-note"><strong>01</strong><span>منتخب برای زندگی روزمره</span></div>
    </div>
</section>
