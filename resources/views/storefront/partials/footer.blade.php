<footer class="av-site-footer" id="footer">
    <div class="av-container">
        <div class="av-footer-grid">
            <div class="av-footer-about">
                <a class="av-brand" href="{{ url('/') }}" aria-label="صفحه اصلی رزهوم">
                    <span class="av-brand-mark"><x-storefront.icon name="logo" size="30" /></span>
                    <span class="av-brand-name"><strong>{{ config('storefront.name', 'رزهوم شاپ') }}</strong><small>لوازم خانه، انتخاب هوشمند</small></span>
                </a>
                <p>انتخاب‌هایی کاربردی و خوش‌ساخت برای خانه؛ از آشپزخانه و لوازم برقی تا جزئیات کوچک دکور.</p>
                <div class="av-socials">
                    @if(\App\Models\StoreSetting::value('instagram_url', config('storefront.social.instagram')))<a href="{{ \App\Models\StoreSetting::value('instagram_url', config('storefront.social.instagram')) }}" aria-label="اینستاگرام"><x-storefront.icon name="instagram" size="16" /></a>@endif
                    @if(\App\Models\StoreSetting::value('telegram_url', config('storefront.social.telegram')))<a href="{{ \App\Models\StoreSetting::value('telegram_url', config('storefront.social.telegram')) }}" aria-label="تلگرام"><x-storefront.icon name="send" size="16" /></a>@endif
                </div>
            </div>
            <div>
                <h3 class="av-footer-title">دسترسی سریع</h3>
                <div class="av-footer-links">
                    <a href="{{ url('/shop') }}">همه محصولات</a>
                    <a href="{{ url('/categories') }}">دسته‌بندی محصولات</a>
                    <a href="{{ url('/offers') }}">پیشنهادهای ویژه</a>
                    <a href="{{ url('/blog') }}">مجله خانه</a>
                    <a href="{{ url('/about') }}">درباره ما</a>
                </div>
            </div>
            <div>
                <h3 class="av-footer-title">راهنمای مشتریان</h3>
                <div class="av-footer-links">
                    <a href="{{ url('/shipping') }}">روش‌های ارسال</a>
                    <a href="{{ url('/returns') }}">رویه بازگشت کالا</a>
                    <a href="{{ url('/faq') }}">پرسش‌های متداول</a>
                    <a href="{{ url('/terms') }}">شرایط و قوانین</a>
                    <a href="{{ url('/privacy') }}">حریم خصوصی</a>
                </div>
            </div>
            <div class="av-footer-contact">
                <h3 class="av-footer-title">ارتباط با رزهوم شاپ</h3>
                @if(\App\Models\StoreSetting::value('contact_phone', config('storefront.contact.phone')))<p>تلفن: {{ \App\Models\StoreSetting::value('contact_phone', config('storefront.contact.phone')) }}</p>@endif
                @if(\App\Models\StoreSetting::value('contact_email', config('storefront.contact.email')))<p>ایمیل: {{ \App\Models\StoreSetting::value('contact_email', config('storefront.contact.email')) }}</p>@endif
                @if(\App\Models\StoreSetting::value('contact_address', config('storefront.contact.address')))<p>{{ \App\Models\StoreSetting::value('contact_address', config('storefront.contact.address')) }}</p>@endif
                <a class="av-text-link" href="{{ url('/contact') }}">تماس با پشتیبانی <x-storefront.icon name="arrow-left" size="14" /></a>
            </div>
        </div>
        <div class="av-footer-bottom">
            <span>© {{ now()->year }} تمامی حقوق این فروشگاه محفوظ است.</span>
            <span>انتخاب‌های خوب، حال خوب خانه</span>
        </div>
    </div>
</footer>
