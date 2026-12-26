@php
    $setting = fn ($key, $fallback = null) => \App\Models\StoreSetting::value($key, config($fallback));
    $instagram = $setting('instagram_url', 'storefront.social.instagram');
    $telegram = $setting('telegram_url', 'storefront.social.telegram');
    $phone = $setting('contact_phone', 'storefront.contact.phone');
    $email = $setting('contact_email', 'storefront.contact.email');
    $address = $setting('contact_address', 'storefront.contact.address');
@endphp
<footer class="av-site-footer" id="footer">
    <div class="av-container">
        <div class="av-footer-grid">
            <div class="av-footer-about">
                <a class="av-brand" href="{{ url('/') }}" aria-label="صفحه اصلی رزهوم شاپ">
                    <span class="av-brand-mark"><x-storefront.icon name="logo" size="26" /></span>
                    <span class="av-brand-name"><strong>{{ config('app.store_name', 'رزهوم شاپ') }}</strong><small>خانه، با سلیقه تو</small></span>
                </a>
                <p>انتخاب‌هایی کاربردی و خوش‌ساخت برای خانه؛ از آشپزخانه و لوازم برقی تا جزئیات کوچک دکور.</p>
                <div class="av-socials">
                    @if($instagram)<a href="{{ $instagram }}" aria-label="اینستاگرام" rel="noopener noreferrer" target="_blank"><x-storefront.icon name="instagram" size="18" /></a>@endif
                    @if($telegram)<a href="{{ $telegram }}" aria-label="تلگرام" rel="noopener noreferrer" target="_blank"><x-storefront.icon name="send" size="18" /></a>@endif
                </div>
                @include('storefront.partials.enamad')
            </div>
            <nav aria-label="دسترسی سریع">
                <h3 class="av-footer-title">دسترسی سریع</h3>
                <div class="av-footer-links">
                    <a href="{{ url('/shop') }}">همه محصولات</a>
                    <a href="{{ url('/categories') }}">دسته‌بندی محصولات</a>
                    <a href="{{ url('/offers') }}">پیشنهادهای ویژه</a>
                    <a href="{{ url('/blog') }}">مجله خانه</a>
                    <a href="{{ url('/about') }}">درباره ما</a>
                </div>
            </nav>
            <nav aria-label="راهنمای مشتریان">
                <h3 class="av-footer-title">راهنمای مشتریان</h3>
                <div class="av-footer-links">
                    <a href="{{ url('/shipping') }}">روش‌های ارسال</a>
                    <a href="{{ url('/returns') }}">رویه بازگشت کالا</a>
                    <a href="{{ url('/faq') }}">پرسش‌های متداول</a>
                    <a href="{{ url('/terms') }}">شرایط و قوانین</a>
                    <a href="{{ url('/privacy') }}">حریم خصوصی</a>
                </div>
            </nav>
            <div class="av-footer-contact">
                <h3 class="av-footer-title">ارتباط با رزهوم شاپ</h3>
                @if($phone)<p>تلفن: <span dir="ltr">{{ $phone }}</span></p>@endif
                @if($email)<p>ایمیل: <span dir="ltr">{{ $email }}</span></p>@endif
                @if($address)<p>{{ $address }}</p>@endif
                <a class="av-text-link" href="{{ url('/contact') }}">تماس با پشتیبانی <x-storefront.icon name="arrow-left" size="14" /></a>
            </div>
        </div>
        <div class="av-footer-bottom">
            <span>© {{ \App\Support\Storefront\Display::digits(now()->year) }} رزهوم شاپ. تمامی حقوق محفوظ است.</span>
            <span>انتخاب‌های خوب، حال خوب خانه</span>
        </div>
    </div>
</footer>
