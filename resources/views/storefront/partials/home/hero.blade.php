@php
$heroSection=$homeSections->get('hero'); $heroContent=data_get($heroSection,'content',[]);
$heroTitle=trim((string)data_get($heroSection,'title','خانه‌ای'));
$heroEmphasis=trim((string)data_get($heroContent,'headline_emphasis','دلنشین‌تر'));
if($heroTitle===''||preg_match('/[A-Za-z]/u',$heroTitle))$heroTitle='خانه‌ای';
if($heroEmphasis!==''&&!preg_match('/[A-Za-z]/u',$heroEmphasis))$heroTitle=trim($heroTitle.' '.$heroEmphasis);
if($heroTitle===''||preg_match('/[A-Za-z]/u',$heroTitle))$heroTitle='خانه‌ای دلنشین‌تر';
$heroKicker=(string)data_get($heroSection,'eyebrow','انتخاب‌های سنجیده برای خانه');
$heroDescription=(string)data_get($heroSection,'description','از لوازم آشپزخانه تا ظروف پذیرایی و جزئیات دکور؛ محصولاتی کاربردی و خوش‌ساخت برای زیباتر شدن لحظه‌های روزمره.');
$heroPrimaryLabel=(string)data_get($heroContent,'primary_label','مشاهده محصولات');
$heroSecondaryLabel=(string)data_get($heroContent,'secondary_label','خرید بر اساس دسته‌بندی');
if(preg_match('/[A-Za-z]/u',$heroKicker))$heroKicker='انتخاب‌های سنجیده برای خانه';
if(preg_match('/[A-Za-z]/u',$heroDescription))$heroDescription='از لوازم آشپزخانه تا ظروف پذیرایی و جزئیات دکور؛ محصولاتی کاربردی و خوش‌ساخت برای زیباتر شدن لحظه‌های روزمره.';
if(preg_match('/[A-Za-z]/u',$heroPrimaryLabel))$heroPrimaryLabel='مشاهده محصولات';
if(preg_match('/[A-Za-z]/u',$heroSecondaryLabel))$heroSecondaryLabel='خرید بر اساس دسته‌بندی';
$heroImage=data_get($heroContent,'image');
$isLegacyHeroImage=is_string($heroImage)&&str_contains($heroImage,'hero-kitchen');
$heroImageUrl=$heroImage&&!$isLegacyHeroImage
 ? (str_starts_with($heroImage,'http://')||str_starts_with($heroImage,'https://')?$heroImage:\Illuminate\Support\Facades\Storage::disk('public')->url($heroImage))
 : Vite::asset('resources/images/storefront/hero-rozhome-retail.avif');
@endphp
<section class="rz-home-hero" id="home" aria-label="معرفی فروشگاه رزهوم">
<img class="rz-home-hero__background" src="{{ $heroImageUrl }}" alt="چیدمان لوازم خانه و آشپزخانه" fetchpriority="high" decoding="async">
<div class="rz-home-hero__inner"><div class="rz-home-hero__copy">
<span class="rz-home-hero__kicker">{{ $heroKicker }}</span>
<h1 class="rz-home-hero__title">{{ $heroTitle }}</h1>
<p class="rz-home-hero__description">{{ $heroDescription }}</p>
<div class="rz-home-hero__actions">
<a class="av-btn av-btn-primary" href="{{ route('storefront.shop.index') }}">{{ $heroPrimaryLabel }} <x-storefront.icon name="arrow-left" size="16" /></a>
<a class="av-btn av-btn-ghost" href="{{ route('storefront.categories.index') }}">{{ $heroSecondaryLabel }}</a>
</div>
<div class="rz-home-hero__highlights" aria-label="مزیت‌های خرید"><span>انتخاب‌های کاربردی</span><span>خرید آسان و مطمئن</span></div>
</div></div></section>
