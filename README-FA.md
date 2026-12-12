# بک‌اند فروشگاه آوند برای Laravel

این بسته لایه Backend و Routeهای Front-end فروشگاه آوند را برای ادغام در یک پروژه Laravel موجود فراهم می‌کند. ساختار با Laravel 11/12 و PHP 8.2+ نوشته شده و به پکیج فروشگاهی ثالث وابسته نیست.

## محتویات

```text
app/
├── Http/Controllers/Storefront/
│   ├── AccountController.php
│   ├── AddressController.php
│   ├── AuthController.php
│   ├── BlogController.php
│   ├── CartController.php
│   ├── CatalogController.php
│   ├── CheckoutController.php
│   ├── CompareController.php
│   ├── ContactController.php
│   ├── ContentController.php
│   ├── HomeController.php
│   ├── NewsletterController.php
│   ├── ProductController.php
│   └── WishlistController.php
├── Models/                 # مدل‌های کاتالوگ، سفارش، محتوا و مشتری
├── Providers/StorefrontServiceProvider.php
├── Services/Storefront/    # CartService و CheckoutService
└── Support/Storefront/     # Presenter و PhoneNumber
config/storefront.php
 database/migrations/      # جداول فروشگاه و افزودن phone به users
 database/seeders/DatabaseSeeder.php + StorefrontSeeder و Seederهای دامنه‌ای
routes/storefront.php
resources/                  # همان Blade/CSS/JS نسخه قبلی، همراه اصلاح قراردادها
```

## ۱. ادغام در پروژه Laravel

فایل ZIP کامل را در ریشه پروژه Laravel استخراج کن و فایل‌ها را با ساختار موجود Merge کن. فایل‌های هم‌نام پروژه را قبل از جایگزینی بررسی کن؛ به‌خصوص `routes/web.php` و `bootstrap/providers.php`.

### آدرس محلی، صفحه اصلی و دامنه اصلی

**Route صفحه اصلی دقیقاً `GET /` است و به `HomeController` متصل می‌شود.** بنابراین وقتی Document Root وب‌سرور روی پوشه `public` همین پروژه تنظیم شده باشد، باز کردن `http://127.0.0.1/` صفحه خانه آوند را نمایش می‌دهد. در حالت اجرای سرور داخلی Laravel، آدرس محلی `http://127.0.0.1:8000/` است.

برای آدرس بدون پورت `http://127.0.0.1/`، وب‌سرور محلی‌ای که از قبل روی سیستم داری باید روی پورت ۸۰ اجرا شود و Document Root آن به پوشه `public` پروژه اشاره کند. این بسته هیچ وب‌سرور یا Apache نصب نمی‌کند و تنظیم نصب جداگانه‌ای هم اضافه نمی‌کند. اگر نمی‌خواهی وب‌سرور محلی را تنظیم کنی، سرور داخلی Laravel را اجرا کن:

برای اجرا با Artisan:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

سپس `http://127.0.0.1:8000/` را باز کن. برای سرور اصلی نیز دامنه باید به همان پوشه `public` اشاره کند؛ هیچ Route جداگانه‌ای برای localhost یا دامنه لازم نیست.

هیچ دامنه یا IP ثابتی در لینک‌های Blade و Routeها قرار داده نشده است؛ لینک‌ها با `route()` ساخته می‌شوند و Host/Protocol درخواست جاری را می‌گیرند. مقدار `APP_URL` را در هر محیط جدا تنظیم کن: لوکال پورت 80 برابر `http://127.0.0.1`، لوکال Artisan برابر `http://127.0.0.1:8000` و سرور برابر `https://your-domain.example`. `APP_URL` برای لینک‌سازی خارج از درخواست HTTP (مثل ایمیل‌ها و CLI) استفاده می‌شود و به‌تنهایی Document Root یا دامنه‌ی وب‌سرور را تغییر نمی‌دهد.

Canonical هر صفحه از آدرس جاری همان درخواست ساخته می‌شود؛ بنابراین localhost به دامنه سرور و دامنه سرور به localhost ارجاع نمی‌دهد. صفحه جستجو `noindex,follow` است. اگر برنامه پشت Reverse Proxy قرار دارد، Trusted Proxyهای Laravel را مطابق IPهای واقعی Proxy تنظیم کن تا Scheme و Host صحیح تشخیص داده شوند.

### ثبت Routeها و صفحه اصلی

فایل `routes/storefront.php` نقطه ورود Routeهای فروشگاه است و فایل‌های تفکیک‌شده‌ی `routes/storefront/` را بارگذاری می‌کند. در `routes/web.php` موجود، Route پیش‌فرض Laravel که `GET /` را به `welcome` می‌فرستد حذف یا جایگزین کن و این خط را اضافه کن:

```php
require __DIR__.'/storefront.php';
```

نمونه‌ی کامل و امن برای ادغام در `routes/web.php.example` قرار دارد. اگر Routeهای دیگری در `web.php` داری، آن‌ها را نگه دار؛ فقط Route تکراری `/` را حذف کن. در نتیجه `GET /` با نام `storefront.home` همیشه صفحه خانه آوند را باز می‌کند.

فایل `routes/web-integration-snippet.php` هم همین راهنما را یادآوری می‌کند؛ آن را به‌عنوان فایل Route مستقل ثبت نکن.

نام‌های conventional ورود و بازیابی رمز (`login`, `password.reset`, ...) حفظ شده‌اند تا Middleware پیش‌فرض Laravel و اعلان ایمیل بازیابی بتوانند آن‌ها را پیدا کنند. بقیه‌ی Routeها با پیشوند نام `storefront.` ثبت می‌شوند. Routeها بر اساس مسئولیت در فایل‌های `auth.php`، `catalog.php`، `commerce.php`، `account.php` و `content.php` جدا شده‌اند.

**جستجو فقط یک URL اصلی دارد:** `GET /search?q=...`. فرم جستجوی هدر و پیشنهادها به همین Route می‌روند. برای سازگاری با لینک‌های قبلی، درخواست `GET /shop?q=...` به `/search?q=...` منتقل می‌شود. `GET /shop` فقط فهرست عمومی محصولات است. جستجو، فیلترها و صفحه‌بندی از دیتابیس خوانده می‌شوند و پارامترها در URL باقی می‌مانند.

### ثبت View Composer

برای اینکه شمارنده سبد خرید و جستجوهای پیشنهادی در Header و Search Panel موجود باشند، Provider را در `bootstrap/providers.php` پروژه Laravel 11/12 اضافه کن:

```php
return [
    App\Providers\AppServiceProvider::class,
    App\Providers\StorefrontServiceProvider::class,
];
```

اگر فایل Providerهای پروژه موارد بیشتری دارد، آن‌ها را نگه دار و فقط کلاس جدید را اضافه کن. در Laravel 10 و پایین‌تر، Provider را در آرایه `providers` فایل `config/app.php` ثبت کن.

### Vite

در `vite.config.js` موجود، ورودی‌های فروشگاه را به ورودی‌های فعلی اضافه کن؛ ورودی‌های قبلی پروژه را حذف نکن:

```js
input: [
    'resources/css/app.css',
    'resources/js/app.js',
    'resources/css/storefront.css',
    'resources/js/storefront.js',
],
```

### اجرا

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
npm install
npm run build
php artisan optimize:clear
php artisan route:list --path=/
php artisan route:list --path=search
```

Seeder پیش‌فرض Laravel اکنون `StorefrontSeeder` را اجرا می‌کند و آن هم چهار Seeder دامنه‌ای مستقل را فراخوانی می‌کند: `StorefrontCatalogSeeder` برای دسته‌بندی/برند/محصول، `StorefrontContentSeeder` برای مقاله/صفحه/FAQ، `StorefrontHomeSeeder` برای سکشن‌های خانه و دیدگاه‌های نمایشی، و `StorefrontCommerceSeeder` برای کوپن و روش ارسال. داده‌های نمونه شامل ۶ دسته‌بندی، ۴ برند، ۱۲ محصول با مشخصات و گالری SVG محلی، ۶ مقاله‌ی منتشرشده، صفحات اطلاعاتی، FAQ، ۱۱ سکشن محتوایی صفحه اصلی، چهار دیدگاه نمایشی، یک کوپن آزمایشی و روش ارسال است. Seederها idempotent هستند و رکوردهای جدید را فقط در صورت نبودن ایجاد می‌کنند؛ بنابراین اجرای مجدد آن‌ها قیمت، موجودی، تعرفه ارسال، شمارنده مصرف کوپن یا محتوای ویرایش‌شده توسط مالک را بازنویسی نمی‌کند. دسته‌بندی قدیمی فقط در صورت خالی‌بودن توضیحات تکمیل می‌شود و متن پیش‌فرض قدیمی درباره ما به متن اولیه آوند ارتقا می‌یابد. پیش از انتشار عمومی، قیمت‌ها، موجودی، مشخصات، کوپن و دیدگاه‌های نمایشی را با اطلاعات واقعی جایگزین یا غیرفعال کن.

## ۲. تنظیمات محیطی

این موارد را در `.env` تنظیم کن. هزینه ارسال را قبل از فعال‌کردن Checkout واقعی تعیین کن:

```dotenv
APP_NAME="Avand Store"

STOREFRONT_CONTACT_PHONE=
STOREFRONT_CONTACT_EMAIL=
STOREFRONT_CONTACT_ADDRESS=
STOREFRONT_CONTACT_HOURS="شنبه تا پنجشنبه، ساعت کاری فروشگاه"
STOREFRONT_INSTAGRAM=
STOREFRONT_TELEGRAM=
STOREFRONT_PRODUCTS_PER_PAGE=12
STOREFRONT_ARTICLES_PER_PAGE=9

# مبلغ به تومان؛ تا زمان تعیین تعرفه خالی بماند.
STOREFRONT_STANDARD_SHIPPING_PRICE=

# پرداخت در محل به‌صورت پیش‌فرض فعال است.
STOREFRONT_COD_ENABLED=true
# انتقال بانکی دستی تا وقتی روند تأیید آن را پیاده نکرده‌ای غیرفعال بماند.
STOREFRONT_MANUAL_TRANSFER_ENABLED=false
```

نام برند در Header از `config('app.store_name', 'آوند')` خوانده می‌شود. در صورت نیاز `store_name` را به `config/app.php` اضافه کن یا متن برند را در View خودت تغییر بده.

## ۳. مدل داده و قرارداد محصول

مبلغ‌ها به **تومان** و به‌صورت عدد صحیح در دیتابیس نگهداری می‌شوند. موجودی، قیمت، قیمت تخفیف‌خورده، وضعیت انتشار و همه‌ی موارد حساس در سرور کنترل می‌شوند.

### Product

فیلدهای اصلی:

- `category_id`, `brand_id`, `name`, `slug`, `sku`
- `short_description`, `description_html`, `image_path`, `gallery`
- `highlights`, `variants`, `specifications` (JSON)
- `price`, `compare_at_price`, `stock`
- `is_featured`, `is_active`, `published_at`

مسیر تصاویر در دیسک `public` نگهداری می‌شود؛ برای مثال `products/steel-pot.webp`. سپس `php artisan storage:link` باید اجرا شده باشد.

### نمونه ثبت محصول واقعی با Tinker

پس از اجرای Migration و Seeder:

```bash
php artisan tinker
```

```php
use App\Models\Category;
use App\Models\Product;

$category = Category::where('slug', 'kitchen')->firstOrFail();

Product::create([
    'category_id' => $category->id,
    'name' => 'نام محصول واقعی',
    'slug' => 'real-product-slug',
    'sku' => 'AV-1001',
    'short_description' => 'توضیح کوتاه محصول',
    'description_html' => '<p>توضیحات تکمیلی محصول</p>',
    'image_path' => 'products/real-product.webp',
    'gallery' => ['products/real-product-2.webp'],
    'highlights' => ['ویژگی اول', 'ویژگی دوم'],
    'variants' => [['id' => 'white', 'label' => 'سفید']],
    'specifications' => [
        ['label' => 'جنس', 'value' => 'استیل'],
        ['label' => 'ظرفیت', 'value' => '۵ لیتر'],
    ],
    'price' => 1250000,
    'compare_at_price' => 1490000,
    'stock' => 12,
    'is_featured' => true,
    'is_active' => true,
    'published_at' => now(),
]);
```

این نمونه فقط قرارداد Model را نشان می‌دهد. Seeder دوازده محصول و تصویر نمایشی وارد می‌کند تا صفحات فروشگاه و جزئیات محصول قابل بررسی باشند؛ قیمت، تصویر، متن و موجودی آن‌ها نمونه‌اند و باید با داده واقعی جایگزین شوند. پنل CRUD ادمین در این بسته وجود ندارد.

## ۴. منطق سبد و Checkout

- سبد خرید با Session کار می‌کند و برای مهمان و کاربر واردشده قابل استفاده است.
- شناسه ردیف سبد از ترکیب شناسه محصول و ویژگی انتخاب‌شده ساخته می‌شود؛ یک محصول با دو Variant می‌تواند دو ردیف مستقل داشته باشد.
- افزودن و به‌روزرسانی تعداد، موجودی و انتشار محصول را بررسی می‌کند.
- کوپن از جدول `coupons` خوانده می‌شود؛ نوع ثابت و درصدی، حداقل مبلغ، سقف تخفیف، بازه زمانی و سقف تعداد مصرف را پشتیبانی می‌کند.
- هنگام ثبت سفارش، محصولات با `lockForUpdate` خوانده می‌شوند؛ قیمت و موجودی دوباره بررسی می‌شود و Order و OrderItem در یک تراکنش ایجاد می‌شوند.
- قیمت، نام، SKU، تصویر و ویژگی انتخابی داخل `order_items` Snapshot می‌شوند تا تغییر بعدی محصول، سابقه سفارش را خراب نکند.
- موجودی در لحظه ثبت سفارش از محصول کم می‌شود. چون پنل مدیریت سفارش در این بسته نیست، عملیات لغو و بازگرداندن موجودی باید در Workflow مدیریت سفارش پروژه پیاده شود.

### داده‌های Checkout

`shipping_methods` را با تعرفه واقعی تکمیل کن. Seeder یک روش ارسال اولیه می‌سازد، اما اگر `STOREFRONT_STANDARD_SHIPPING_PRICE` خالی باشد قیمت آن `NULL` می‌ماند و ثبت سفارش تا تعیین تعرفه متوقف می‌شود. Seeder عمداً تعرفه‌ی ثبت‌شده را بازنویسی نمی‌کند. اگر قبلاً Seeder اجرا شده و قیمت خالی مانده، تعرفه را با پنل مدیریت خودت یا Tinker ثبت کن:

```bash
php artisan tinker
```

```php
App\Models\ShippingMethod::where('name', 'ارسال سراسری')->update(['price' => 50000]);
```

مبلغ نمونه را با تعرفه‌ی واقعی خودت جایگزین کن.


صفحه «درباره آوند» با متن معرفی عمومی اولیه منتشر می‌شود؛ صفحات ارسال، مرجوعی، شرایط و حریم خصوصی به‌صورت پیش‌نویس (غیرقابل‌نمایش عمومی) می‌مانند تا سیاست واقعی فروشگاه وارد شود. پس از تکمیل آن‌ها، `is_published` را فعال کن. روش پرداخت پیش‌فرض فقط «پرداخت هنگام تحویل» است. درگاه آنلاین، callback، verify، refund و تسویه در این بسته پیاده نشده است. گزینه انتقال بانکی دستی نیز پیش‌فرض خاموش است؛ آن را تا زمان پیاده‌سازی تأیید پرداخت فعال نکن. برای درگاه آنلاین باید Driver اختصاصی همان PSP به Checkout افزوده شود و سفارش تنها پس از Verify معتبر به حالت پرداخت‌شده برود.

## ۵. احراز هویت و نشانی‌ها

- ثبت‌نام با شماره موبایل ایران انجام می‌شود؛ ایمیل اختیاری است.
- شماره‌های فارسی/عربی به رقم لاتین و قالب `09xxxxxxxxx` نرمال می‌شوند.
- ورود با شماره موبایل یا ایمیل انجام می‌شود.
- رمز عبور حداقل ۸ کاراکتر و شامل حرف و عدد است.
- بازیابی رمز در نسخه فعلی ایمیلی است و به تنظیم درست Mail در Laravel نیاز دارد. بازیابی پیامکی بدون سرویس پیامک پیاده نشده است.
- Migration ستون `phone` را به جدول استاندارد `users` اضافه و `email` را nullable می‌کند؛ قبل از اجرا، ساختار جدول users پروژه را بررسی کن.
- نشانی‌های هر کاربر فقط با شناسه همان کاربر خوانده و تغییر داده می‌شوند.

## ۶. Routeهای اصلی

| Method | URI | کاربرد |
|---|---|---|
| GET | `/` | صفحه اصلی |
| GET | `/shop` | کاتالوگ و فیلتر محصولات |
| GET | `/search?q=...` | جستجوی محصولات از دیتابیس؛ URL اصلی نتایج |
| GET | `/shop?q=...` | مسیر سازگاری؛ به `/search?q=...` هدایت می‌شود |

| GET | `/categories` | دسته‌بندی‌ها |
| GET | `/categories/{slug}` | محصولات دسته |
| GET | `/offers` | محصولات تخفیف‌دار |
| GET | `/products/{slug}` | جزئیات محصول |
| POST | `/products/{slug}/reviews` | ثبت دیدگاه، نیازمند ورود |
| GET | `/cart` | سبد خرید |
| POST/PATCH/DELETE | `/cart/items...` | مدیریت اقلام سبد |
| POST | `/cart/coupon` | اعمال کوپن |
| GET/POST/DELETE | `/wishlist...` | علاقه‌مندی‌ها |
| GET/POST/DELETE | `/compare...` | مقایسه |
| GET/POST | `/checkout` | تکمیل و ثبت سفارش |
| GET | `/checkout/success/{orderNumber}` | نتیجه ثبت سفارش |
| GET/POST | `/login`, `/register` | ورود و ثبت‌نام |
| GET/POST | `/password/...` | بازیابی ایمیلی رمز |
| POST | `/logout` | خروج |
| GET/POST/PUT/DELETE | `/account/...` | حساب، سفارش‌ها، نشانی‌ها و پروفایل |
| GET | `/blog`, `/blog/{slug}` | مجله |
| GET | `/about`, `/shipping`, `/returns`, `/faq`, `/terms`, `/privacy` | صفحات اطلاعاتی |
| GET/POST | `/contact` | صفحه تماس و ثبت پیام |
| POST | `/newsletter` | عضویت خبرنامه |

## ۷. نکات امنیتی و محدوده

1. شرح محصول، بدنه مقاله و صفحات اطلاعاتی در Blade با خروجی HTML رندر می‌شوند. قبل از ذخیره از پنل ادمین، HTML را با Allow-list واقعی پاک‌سازی کن؛ هیچ محتوای ورودی مشتری را به این فیلدها وارد نکن.
2. محاسبه‌ی زنده‌ی JavaScript در سبد صرفاً پیش‌نمایش رابط کاربری است؛ قیمت و مبلغ نهایی همیشه در سرور دوباره محاسبه و اعتبارسنجی می‌شوند.
3. Wishlist و Compare در این نسخه Session-based هستند؛ به حساب کاربر و دستگاه‌های دیگر Sync نمی‌شوند.
4. نرخ ارسال، شرایط مرجوعی، مشخصات تماس، متن نهایی صفحات حقوقی و داده‌های نمونه محصولات باید با اطلاعات واقعی فروشگاه تکمیل شوند. FAQ اولیه در Seeder درج شده و قابل ویرایش است.
5. مدیریت محصول/دسته/برند/کوپن/مقاله، پنل ادمین، Workflow پردازش/لغو سفارش، درگاه پرداخت آنلاین، وب‌هوک، پیامک و اعلان ایمیلی سفارش خارج از محدوده این Front-end backend هستند.
6. در محیط Production حتماً از HTTPS، Session امن، رمزگذاری کوکی، Backup دیتابیس، صف ایمیل و محدودیت تلاش ورود استفاده کن.

## ۸. بررسی فنی انجام‌شده

- فایل‌های PHP پروژه با PHP 8.4 از نظر Syntax بررسی شده‌اند.
- Routeها و نام‌گذاری متدهای فرم با actionهای موجود در Blade تطبیق داده شده‌اند.
- اجرای واقعی Migration، تست HTTP و ثبت سفارش در یک Laravel application انجام نشده؛ چون این بسته یک Overlay برای ادغام در پروژه Laravel موجود است و Vendor/اتصال دیتابیس پروژه مقصد را ندارد.


### محتوای دمو و دارایی‌های تصویری

`DatabaseSeeder` با اجرای `php artisan db:seed` همه‌ی Seederهای دامنه‌ای آوند را از طریق `StorefrontSeeder` فراخوانی می‌کند. این Seederها همه‌ی بخش‌های اصلی کاتالوگ و محتوای نمایشی را پر می‌کنند: ۶ دسته‌بندی اصلی، ۴ برند نمونه، ۱۲ محصول با SKU/قیمت/موجودی/ویژگی/مشخصات/Variant، ۶ مقاله، ۵ صفحه اطلاعاتی (صفحات حقوقی پیش‌نویس می‌مانند)، FAQ، سکشن‌های پویای خانه، دیدگاه‌های نمایشی، کوپن `AVAND10` و روش ارسال.

تصاویر محصولات و مجله، SVGهای سبک و محلی هستند و در مسیر `storage/app/public/storefront/demo/` قرار دارند. کل این پوشه را در پروژه مقصد Merge کن و سپس `php artisan storage:link` را اجرا کن. تصاویر Hero در `resources/images/storefront/` باقی می‌ماند و از طریق Vite مدیریت می‌شود.

**مهم برای محیط واقعی:** قیمت و موجودی محصولات Seed شده دمو هستند. `AVAND10` یک کد آزمایشی فعال با ۱۰٪ تخفیف است؛ پیش از انتشار عمومی تغییر یا غیرفعالش کن. چهار دیدگاه با نام «کاربر نمونه» و فیلد `is_demo=true` صرفاً برای نمایش رابط هستند و نظر خریدار واقعی نیستند. هیچ حساب کاربری یا ایمیل ساختگی، سفارش جعلی یا امتیاز محصول ساختگی ساخته نمی‌شود؛ دیدگاه واقعی محصول فقط از کاربر احراز هویت‌شده ثبت و بعد از تأیید نمایش داده می‌شود. صفحه‌های ارسال، مرجوعی، شرایط و حریم خصوصی پیش‌نویس و unpublished می‌مانند تا سیاست واقعی فروشگاه وارد شود. هزینه ارسال اگر در `STOREFRONT_STANDARD_SHIPPING_PRICE` تنظیم نشده باشد `NULL` می‌ماند و Checkout باید تا ثبت تعرفه واقعی متوقف بماند.

### انیمیشن و کارایی

بخش Scrollytelling صفحه خانه از جریان طبیعی سند استفاده می‌کند و اسکرول کاربر را قفل یا کنترل نمی‌کند. تصویر سمت دیداری در دسکتاپ sticky می‌شود و مراحل با یک `IntersectionObserver` به‌روزرسانی می‌شوند؛ در موبایل پنل به چیدمان عادی تبدیل می‌شود. انیمیشن ورود عناصر نیز با یک Observer مشترک و فقط با `opacity` و `transform` اجرا می‌شود. `prefers-reduced-motion` رعایت شده، تصاویر محتوایی lazy-load و decode async می‌شوند و Hero با `fetchpriority=high` بارگذاری می‌شود.
