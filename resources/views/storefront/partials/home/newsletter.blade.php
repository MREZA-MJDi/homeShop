<section class="av-newsletter">
    <div class="av-container av-newsletter-inner av-reveal">
        <div class="av-newsletter-copy"><h2>تازه‌های خانه را زودتر ببین</h2><p>برای دریافت پیشنهادهای منتخب و معرفی محصولات جدید، عضو خبرنامه‌ی آوند شو.</p></div>
        <form class="av-newsletter-form" id="newsletterForm" method="POST" action="{{ url('/newsletter') }}">
            @csrf
            <input name="email" aria-label="آدرس ایمیل" placeholder="ایمیل شما برای دریافت خبرها" required type="email" autocomplete="email">
            <button type="submit">عضویت در خبرنامه</button>
        </form>
    </div>
</section>
