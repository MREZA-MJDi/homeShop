# بسته نهایی اصلاحیه رزهوم — homeShop

این بسته برای مخزن `MREZA-MJDi/homeShop` و ساختار Laravel 12 + Blade تهیه شده است.
فایل‌ها Overlay هستند؛ محتویات ZIP را در ریشه پروژه Extract کنید و فایل‌های هم‌نام را جایگزین کنید.

## چه چیزی داخل بسته است؟
- `apply-rozhome-branding.ps1`: نصب‌کننده یکپارچهٔ هویت برند رزهوم، زبان و فونت، متادیتای SEO، داده‌های نمایشی و پولیش UI/UX.
- `resources/css/storefront/rozhome-polish.css`: لایهٔ تکمیلی استایل برای کامپوننت‌ها، فاصله‌ها، فوکوس، ریسپانسیو و ناوبری.
- `resources/js/storefront/header.js` داخل نصب‌کننده: بازنویسی رفتار منوی موبایل، بستن با Escape/کلیک بیرون، واکنش به resize، فوکوس جست‌وجو و نوار پیشرفت.
- `app/`, `config/`, `database/`, `resources/views/`, `routes/web-integration.php`: بستهٔ پنل بازاریابی، مدیریت سکشن‌ها، درخواست تماس و داشبورد فروش.

## نصب پیشنهادی (Windows / PowerShell)

1. از پروژه یک Commit یا Backup بگیر.
2. ZIP را در ریشه مخزن Extract کن.
3. PowerShell را در ریشه پروژه باز کن.
4. اگر تغییرات محلی داری، ابتدا Commit یا Stash کن؛ اسکریپت عمداً روی Working Tree کثیف اجرا نمی‌شود.
5. اجرا:

```powershell
powershell -ExecutionPolicy Bypass -File .\apply-rozhome-branding.ps1
```

اسکریپت در صورت قرار داشتن روی `main`، شاخه `feature/rozhome-branding-fa` را می‌سازد/انتخاب می‌کند و پیش از تغییر فایل‌ها نسخه پشتیبان را در `.git/rozhome-branding-backup-*` قرار می‌دهد.

## اتصال پنل بازاریابی

این بسته مسیرهای پنل را در فایل مستقل `routes/web-integration.php` قرار داده تا `routes/web.php` موجود کورکورانه جایگزین نشود.
محتوای این فایل را با بررسی middleware و ساختار route فعلی به `routes/web.php` اضافه کن؛ include فعلی `storefront.php` باید حفظ شود.

مسیرهای پیشنهادی:
- `/admin`
- `/admin/marketing/sections`
- `/admin/callback-requests`
- `POST /callback-requests`

برای دسترسی پنل، مقدار `STORE_ADMIN_EMAILS` را در `.env` تنظیم کن. مثال:
`STORE_ADMIN_EMAILS=owner@example.com,manager@example.com`

## پس از نصب

```bash
php artisan optimize:clear
php artisan migrate
php artisan db:seed
php artisan route:list
php artisan test
npm run build
```

`db:seed` را فقط پس از بازبینی Seederها و روی دیتابیس درست اجرا کن. پیش از اجرا از دیتابیس نسخه پشتیبان بگیر.

## نکات مهم و محدودیت‌های صادقانه

- این ZIP روی نسخهٔ کامل محلی پروژه اجرا نشده؛ در این محیط امکان Clone/اجرای Laravel و تست مرورگر روی مخزن فراهم نبود. بنابراین آن را «تست Production» تلقی نکن.
- اسکریپت برندینگ از روی فایل‌های موجود در مخزن تهیه شده و چند تغییر را با تطبیق دقیق متن اعمال می‌کند؛ اگر نسخه فایل‌های محلی با `main` بررسی‌شده فرق کرده باشد، اسکریپت در محل عدم تطبیق متوقف می‌شود تا تغییر اشتباه انجام ندهد.
- فایل‌های پنل بازاریابی نیازمند ادغام مسیرها هستند؛ صرف کپی پوشه‌ها به‌تنهایی مسیرها را فعال نمی‌کند.
- وضعیت پرداخت و نام ستون‌های سفارش باید با درگاه و schema واقعی پروژه تطبیق داده شوند. هیچ پرداخت یا callback درگاهی شبیه‌سازی نشده است.
- فونت IRANYekanX باید در مسیر `resources/iranyekanx/IRANYekanXVF.woff2` موجود باشد؛ فایل فونت به دلیل مجوز، داخل ZIP تکرار نشده است.
- فایل `.env` و کلید برنامه، دیتابیس، رمزها و تنظیمات ایمیل بازنویسی نمی‌شوند.


## اصلاحیه سازگاری Windows PowerShell 5.1
نسخهٔ فعلی اسکریپت با UTF-8 BOM و پایان‌خط Windows ذخیره شده تا متن فارسی در Windows PowerShell 5.1 به‌صورت صحیح خوانده شود.
