@php
$heroSection = $homeSections->get('hero');
$heroContent = data_get($heroSection, 'content', []);

$heroTitleSource = trim((string) data_get($heroSection, 'title', 'خانه‌ای'));
$heroEmphasis = trim((string) data_get($heroContent, 'headline_emphasis', 'دلنشین‌تر'));
$heroTitle = 'خانه‌ای دلنشین‌تر';

if (
    $heroTitleSource !== ''
    && ! preg_match('/[A-Za-z]/u', $heroTitleSource)
    && mb_strlen($heroTitleSource) <= 9
    && $heroEmphasis !== ''
    && ! preg_match('/[A-Za-z]/u', $heroEmphasis)
    && mb_strlen($heroEmphasis) <= 12
) {
    $heroTitle = trim($heroTitleSource.' '.$heroEmphasis);
}

$heroKicker = (string) data_get($heroSection, 'eyebrow', 'برای خانه‌ای که دوستش دارید');
$heroDescription = (string) data_get($heroSection, 'description', 'از ابزارهای آشپزی تا لوازم برقی و جزئیات دکور؛ انتخاب‌هایی کاربردی، خوش‌ساخت و ماندگار برای خانه.');
$heroPrimaryLabel = (string) data_get($heroContent, 'primary_label', 'مشاهده محصولات');
$heroSecondaryLabel = (string) data_get($heroContent, 'secondary_label', 'خرید بر اساس دسته‌بندی');

if (preg_match('/[A-Za-z]/u', $heroKicker) || mb_strlen($heroKicker) > 40) {
    $heroKicker = 'برای خانه‌ای که دوستش دارید';
}
if (preg_match('/[A-Za-z]/u', $heroDescription) || mb_strlen($heroDescription) > 170) {
    $heroDescription = 'از ابزارهای آشپزی تا لوازم برقی و جزئیات دکور؛ انتخاب‌هایی کاربردی، خوش‌ساخت و ماندگار برای خانه.';
}
if (preg_match('/[A-Za-z]/u', $heroPrimaryLabel)) {
    $heroPrimaryLabel = 'مشاهده محصولات';
}
if (preg_match('/[A-Za-z]/u', $heroSecondaryLabel)) {
    $heroSecondaryLabel = 'خرید بر اساس دسته‌بندی';
}

$heroImage = data_get($heroContent, 'image');
$isLegacyHeroImage = is_string($heroImage) && str_contains($heroImage, 'hero-rozhome-retail');
$heroImageUrl = $heroImage && ! $isLegacyHeroImage
    ? (str_starts_with($heroImage, 'http://') || str_starts_with($heroImage, 'https://') ? $heroImage : \Illuminate\Support\Facades\Storage::disk('public')->url($heroImage))
    : Vite::asset('resources/images/storefront/hero-kitchen.webp');
@endphp
<section class="rz-home-hero" id="home" aria-label="معرفی فروشگاه رزهوم">
    <img class="rz-home-hero__background" src="{{ $heroImageUrl }}" alt="چیدمان لوازم خانه و آشپزخانه" fetchpriority="high" decoding="async">
    <div class="rz-home-hero__inner">
        <div class="rz-home-hero__copy">
            <span class="rz-home-hero__kicker">{{ $heroKicker }}</span>
            <h1 class="rz-home-hero__title">{{ $heroTitle }}</h1>
            <p class="rz-home-hero__description">{{ $heroDescription }}</p>
            <div class="rz-home-hero__actions">
                <a class="av-btn av-btn-primary" href="{{ route('storefront.shop.index') }}">{{ $heroPrimaryLabel }} <x-storefront.icon name="arrow-left" size="16" /></a>
                <a class="av-btn av-btn-ghost" href="{{ route('storefront.categories.index') }}">{{ $heroSecondaryLabel }}</a>
            </div>
            <div class="rz-home-hero__highlights" aria-label="مزیت‌های خرید">
                <span>انتخاب‌های کاربردی</span>
                <span>خرید آسان و مطمئن</span>
            </div>
        </div>
    </div>
</section>
