# بازطراحی استوفرانت رزهوم

## نصب
1. محتویات این زیپ را روی ریشه‌ی پروژه (کنار پوشه‌ی `resources`) کپی و جایگزین کن.
2. این فایل‌های قدیمی را **حذف کن** (دیگر import نمی‌شوند و فقط تداخل ایجاد می‌کنند):
   ```
   resources/css/storefront/foundation.css
   resources/css/storefront/shell-and-home.css
   resources/css/storefront/motion.css
   resources/css/storefront/responsive.css
   resources/css/storefront/design-refinements.css
   resources/css/storefront/responsive-refinements.css
   resources/css/storefront/experience-system.css
   resources/css/storefront/rezhome-editorial.css
   resources/css/storefront/rozhome-polish.css
   resources/js/storefront/reveal.js
   ```
3. `npm run build` (یا `npm run dev`) و بعد `php artisan view:clear`.

## ریشه‌ی مشکلات که پیدا شد
- **فونت اصلاً لود نمی‌شد:** `@font-face` در فایلی بود که به `storefront.css` import نشده بود؛ همه‌چیز با Tahoma نمایش داده می‌شد.
- **۹ فایل CSS که هرکدام قبلی را override می‌کرد** (۱۱۶KB، سه «سبک» متفاوت روی هم).
- **هدر دو رفتار داشت** (صفحه اصلی fixed/شفاف، بقیه sticky) و با JS جابه‌جا می‌شد.
- **آیکن `rozhome` وجود نداشت** → لوگوی هدر خالی بود.
- **باگ بحرانی صفحه محصول:** کلاس `HtmlSanitizer` بدون بک‌اسلش نوشته شده بود و صفحه خطا می‌داد.
- فونت‌های ۹ تا ۱۳ پیکسل، `letter-spacing` روی متن فارسی (حروف را از هم جدا می‌کند)، متن لاتین «REZHOME — OBJECTS…» وسط صفحه‌ی RTL.
- نام برند ترکیبی از «رزهوم» و «آوند» بود.

## ساختار جدید CSS
`tokens` ← `base` ← `shell` ← `components` ← `home` ← `pages`
همه‌ی رنگ، سایز، شعاع و سایه فقط در `tokens.css` تعریف می‌شود.
نام کلاس‌ها (`av-*`) و کل منطق Blade/Laravel دست‌نخورده است.

## تست نشده
محیط من PHP/Laravel نداشت؛ CSS و مارکاپ را با پیش‌نمایش استاتیک در مرورگر تست کردم (دسکتاپ و موبایل: خانه، فروشگاه، محصول، سبد). صفحات پرداخت، حساب کاربری و ورود فقط با CSS پوشش داده شدند. بعد از نصب، یک نگاه سریع به آن‌ها بینداز.
