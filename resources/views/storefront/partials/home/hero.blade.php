@php
    $heroSection = $homeSections->get('hero');
    $heroContent = data_get($heroSection, 'content', []);
    $heroImage = data_get($heroContent, 'image');
    $heroImageUrl = $heroImage
        ? (str_starts_with($heroImage, 'http://') || str_starts_with($heroImage, 'https://') ? $heroImage : \Illuminate\Support\Facades\Storage::disk('public')->url($heroImage))
        : Vite::asset('resources/images/storefront/hero-kitchen.webp');
@endphp
<section class="rz-home-hero" id="home" aria-label="معرفی فروشگاه">
    <div class="rz-home-hero__copy">
        <span class="rz-home-hero__kicker">{{ data_get($heroSection, 'eyebrow', 'اشیای خانه، با نگاه دقیق‌تر') }}</span>
        <h1 class="rz-home-hero__title">{{ data_get($heroSection, 'title', 'خانه از انتخاب‌های کوچک ساخته می‌شود.') }}<em>{{ data_get($heroContent, 'headline_emphasis', 'انتخابی که می‌ماند.') }}</em></h1>
        <p class="rz-home-hero__description">{{ data_get($heroSection, 'description', 'از ابزارهای آشپزی تا ظروف پذیرایی و جزئیات دکور؛ مجموعه‌ای سنجیده از وسایلی که زیبایی را با کارایی روزمره همراه می‌کنند.') }}</p>
        <div class="rz-home-hero__actions">
            <a class="av-btn av-btn-primary" href="{{ route('storefront.shop.index') }}">{{ data_get($heroContent, 'primary_label', 'ورود به مجموعه') }} <x-storefront.icon name="arrow-left" size="16" /></a>
            <a class="av-btn av-btn-ghost" href="{{ route('storefront.categories.index') }}">{{ data_get($heroContent, 'secondary_label', 'مرور دسته‌ها') }}</a>
        </div>
        <span class="rz-home-hero__index">ROZHOME SHOP — HOME APPLIANCES & LIVING / 01</span>
    </div>
    <div class="rz-home-hero__visual">
        <img data-hero-image src="{{ $heroImageUrl }}" alt="{{ data_get($heroSection, 'title', 'چیدمان منتخب برای خانه') }}" fetchpriority="high">
        <div class="rz-home-hero__visual-note"><strong>01</strong><span>{{ data_get($heroContent, 'note', 'منتخب برای زندگی روزمره') }}</span></div>
    </div>
</section>
