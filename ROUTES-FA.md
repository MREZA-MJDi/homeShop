# نقشه Routeهای فروشگاه آوند

فایل اصلی Routeها: `routes/storefront.php`

برای ثبت، این خط را به `routes/web.php` موجود اضافه کنید:

```php
require __DIR__.'/storefront.php';
```

## رفتار آدرس پایه و محیط اجرا

- `GET /` با نام `storefront.home` صفحه اصلی فروشگاه را از `HomeController` نمایش می‌دهد.
- روی XAMPP/Apache با Document Root صحیح: `http://127.0.0.1/`
- با سرور داخلی Laravel: `http://127.0.0.1:8000/`
- روی سرور: `https://your-domain.example/`
- برای هر سه محیط همان Route استفاده می‌شود؛ Route بر اساس دامنه یا IP محدود نشده است.
- Document Root وب‌سرور باید پوشه `public` پروژه باشد. نمونه XAMPP در `apache/avand-local-vhost.conf` قرار دارد.
- Route پیش‌فرض Laravel برای `GET /` که View خوش‌آمدگویی را برمی‌گرداند باید حذف شود تا Route خانه فروشگاه یگانه باشد.

## احراز هویت

| Method | URI | نام Route | دسترسی |
|---|---|---|---|
| GET | `/login` | `login` | مهمان |
| POST | `/login` | `login.store` | مهمان، محدودشده |
| GET | `/register` | `register` | مهمان |
| POST | `/register` | `register.store` | مهمان، محدودشده |
| GET | `/password/forgot` | `password.request` | مهمان |
| POST | `/password/email` | `password.email` | مهمان، محدودشده |
| GET | `/password/reset/{token}` | `password.reset` | مهمان |
| POST | `/password/reset` | `password.update` | مهمان، محدودشده |
| POST | `/logout` | `logout` | احراز هویت |

## صفحات عمومی و کاتالوگ

| Method | URI | نام Route |
|---|---|---|
| GET | `/` | `storefront.home` |
| GET | `/shop` | `storefront.shop.index` |
| GET | `/search` | `storefront.search` |
| GET | `/categories` | `storefront.categories.index` |
| GET | `/categories/{slug}` | `storefront.categories.show` |
| GET | `/offers` | `storefront.offers` |
| GET | `/products/{slug}` | `storefront.products.show` |
| POST | `/products/{slug}/reviews` | `storefront.products.reviews.store` |
| GET | `/blog` | `storefront.blog.index` |
| GET | `/blog/{slug}` | `storefront.blog.show` |
| GET | `/contact` | `storefront.contact` |
| POST | `/contact` | `storefront.contact.store` |
| GET | `/about` | `storefront.pages.about` |
| GET | `/shipping` | `storefront.pages.shipping` |
| GET | `/returns` | `storefront.pages.returns` |
| GET | `/faq` | `storefront.pages.faq` |
| GET | `/terms` | `storefront.pages.terms` |
| GET | `/privacy` | `storefront.pages.privacy` |
| POST | `/newsletter` | `storefront.newsletter.store` |

## خرید

| Method | URI | نام Route |
|---|---|---|
| GET | `/cart` | `storefront.cart.index` |
| POST | `/cart/items` | `storefront.cart.items.store` |
| PATCH | `/cart/items/{itemId}` | `storefront.cart.items.update` |
| DELETE | `/cart/items/{itemId}` | `storefront.cart.items.destroy` |
| POST | `/cart/coupon` | `storefront.cart.coupon` |
| GET | `/wishlist` | `storefront.wishlist.index` |
| POST | `/wishlist/items` | `storefront.wishlist.items.store` |
| DELETE | `/wishlist/items/{productId}` | `storefront.wishlist.items.destroy` |
| GET | `/compare` | `storefront.compare.index` |
| POST | `/compare/items` | `storefront.compare.items.store` |
| DELETE | `/compare/items/{productId}` | `storefront.compare.items.destroy` |
| GET | `/checkout` | `storefront.checkout.index` |
| POST | `/checkout` | `storefront.checkout.store` |
| GET | `/checkout/success/{orderNumber}` | `storefront.checkout.success` |

## حساب مشتری (تمام مسیرها نیازمند احراز هویت)

| Method | URI | نام Route |
|---|---|---|
| GET | `/account` | `storefront.account.index` |
| GET | `/account/orders` | `storefront.account.orders.index` |
| GET | `/account/orders/{orderId}` | `storefront.account.orders.show` |
| GET | `/account/profile` | `storefront.account.profile.edit` |
| PUT | `/account/profile` | `storefront.account.profile.update` |
| GET | `/account/addresses` | `storefront.account.addresses.index` |
| GET | `/account/addresses/create` | `storefront.account.addresses.create` |
| POST | `/account/addresses` | `storefront.account.addresses.store` |
| GET | `/account/addresses/{addressId}/edit` | `storefront.account.addresses.edit` |
| PUT | `/account/addresses/{addressId}` | `storefront.account.addresses.update` |
| DELETE | `/account/addresses/{addressId}` | `storefront.account.addresses.destroy` |

تمام Routeهای به‌جز ورود، ثبت‌نام، بازیابی رمز و خروج در گروه نام‌گذاری `storefront.*` هستند.

## جستجو و آدرس محیط‌ها

- URL اصلی جستجو: `GET /search?q=...`
- `GET /shop` فقط فهرست محصولات است.
- لینک قدیمی `/shop?q=...` برای سازگاری به `/search?q=...` هدایت می‌شود.
- تمام URLهای داخلی با نام Route ساخته می‌شوند؛ دامنه/IP در Blade هاردکد نشده است.
- Canonical بر اساس Host درخواست جاری ساخته می‌شود؛ `APP_URL` در `.env` هر محیط برای لینک‌سازی خارج از درخواست تنظیم شود.
