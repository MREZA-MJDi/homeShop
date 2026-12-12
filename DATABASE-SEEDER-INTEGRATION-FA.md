# اتصال Seeder آوند

چهار Seeder دامنه‌ای به‌صورت مستقل و idempotent نگهداری می‌شوند و `StorefrontSeeder` آن‌ها را به ترتیب فراخوانی می‌کند:

- `StorefrontCatalogSeeder`: دسته‌بندی‌ها، برندها و محصولات نمونه
- `StorefrontContentSeeder`: مقاله‌ها، صفحات اطلاعاتی و FAQ
- `StorefrontHomeSeeder`: سکشن‌های صفحه اصلی و دیدگاه‌های نمایشی
- `StorefrontCommerceSeeder`: کوپن دمو و روش ارسال بدون تعرفه‌ی ساختگی

در بسته، `DatabaseSeeder` نیز به `StorefrontSeeder` متصل شده است. پس از ادغام فایل‌ها، اجرای استاندارد زیر همه‌ی داده‌های لازم را وارد می‌کند:

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

اگر پروژه مقصد از قبل `database/seeders/DatabaseSeeder.php` دارد، آن را جایگزین نکنید؛ فقط فراخوانی زیر را به متد `run()` موجود اضافه کنید و Seederهای قبلی پروژه را نگه دارید:

```php
$this->call(StorefrontSeeder::class);
```

تصاویر SVG محلی Seeder در `storage/app/public/storefront/demo/` قرار دارند و باید همراه فایل‌ها Merge شوند. قیمت و موجودی محصولات، کوپن `AVAND10` و دیدگاه‌ها داده‌ی نمونه‌اند. دیدگاه‌ها با `is_demo=true` علامت‌گذاری شده‌اند و نظر خریداران واقعی نیستند. هیچ کاربر یا سفارش ساختگی ایجاد نمی‌شود.

تعرفه‌ی ارسال عمداً نامشخص باقی می‌ماند؛ مقدار واقعی را در `STOREFRONT_STANDARD_SHIPPING_PRICE` تنظیم کنید. صفحات ارسال، مرجوعی، شرایط و حریم خصوصی تا ورود سیاست‌های واقعی منتشر نمی‌شوند.
