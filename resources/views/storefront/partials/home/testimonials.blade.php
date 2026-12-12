@if(!empty($testimonials) && count($testimonials))
<section class="av-section av-testimonial-section">
    <div class="av-container av-testimonial-shell">
        <div class="av-testimonial-intro av-reveal"><span class="av-section-kicker">از زبان خریداران</span><h2 class="av-section-title">تجربه‌ی خوب،<br>از انتخاب درست شروع می‌شود.</h2><p>کیفیت محصول و تجربه‌ی خرید، هر دو به یک اندازه اهمیت دارند.</p></div>
        <div class="av-testimonial-card av-reveal av-delay-1" data-testimonial-slider>
            <div class="av-testimonial-controls"><button class="av-round-control" type="button" data-testimonial-prev aria-label="نظر قبلی"><x-storefront.icon name="chevron-right" size="14" /></button><button class="av-round-control" type="button" data-testimonial-next aria-label="نظر بعدی"><x-storefront.icon name="chevron-left" size="14" /></button></div>
            @foreach($testimonials as $index => $testimonial)
                <article class="av-testimonial-slide {{ $index === 0 ? 'is-active' : '' }}" data-testimonial-slide>
                    <div class="av-quote-mark">“</div><p class="av-testimonial-text">{{ data_get($testimonial, 'body') }}</p>
                    <div class="av-customer"><div class="av-customer-info"><div class="av-avatar">{{ mb_substr(data_get($testimonial, 'customer_name', 'م'), 0, 1) }}</div><div><strong>{{ data_get($testimonial, 'customer_name') }}</strong><small>{{ data_get($testimonial, 'product_name', 'خریدار آوند') }}</small></div></div><div class="av-stars" aria-label="امتیاز {{ data_get($testimonial, 'rating', 5) }} از ۵">{{ str_repeat('★', max(1,min(5,(int)data_get($testimonial,'rating',5)))) }}</div></div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
