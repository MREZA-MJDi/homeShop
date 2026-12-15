<section class="av-newsletter">
    <div class="av-container av-newsletter-inner">
        <div class="av-newsletter-copy"><h2>تازه‌های خانه را زودتر ببین</h2><p>برای دریافت پیشنهادهای منتخب و معرفی محصولات جدید، عضو خبرنامه‌ی رزهوم شو.</p></div>
        <form class="av-newsletter-form" id="newsletterForm" method="POST" action="{{ url('/newsletter') }}">
            @csrf
            <input name="email" aria-label="آدرس ایمیل" placeholder="ایمیل خود را بنویسید" required type="email" autocomplete="email">
            <button type="submit">عضویت</button>
        </form>
    </div>
</section>
