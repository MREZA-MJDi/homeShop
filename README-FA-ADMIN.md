# ورود مدیر رزهوم — homeShop

## چه چیزی اضافه می‌شود؟
- مسیرهای پنل مدیریت `/admin`، محتوای صفحه اصلی و درخواست‌های تماس.
- فرمان امن `php artisan store:admin:create` برای ساخت/به‌روزرسانی حساب مدیر.
- ایمیل مدیر به‌صورت خودکار به `STORE_ADMIN_EMAILS` در `.env` اضافه می‌شود.
- رمز با ورودی مخفی دریافت می‌شود و در خروجی ترمینال چاپ نمی‌شود.
- دسترسی پنل با allow-list ایمیل فعلی پروژه کنترل می‌شود؛ نقش/ستون جدیدی در دیتابیس ساخته نمی‌شود.

## نصب
از ریشه پروژه در CMD:
```cmd
git switch -c feature/rozhome-admin-access
```
اگر این شاخه از قبل وجود دارد، نام دیگری انتخاب کن.

ZIP را در پوشه موقت Extract کن و فایل `install-rozhome-admin.ps1` و پوشه `payload` را به ریشه پروژه کپی کن. سپس:
```cmd
powershell -NoProfile -ExecutionPolicy Bypass -File ".\install-rozhome-admin.ps1"
```
اسکریپت فقط روی شاخه غیر main/master اجرا می‌شود و پیش از جایگزینی، از فایل‌های موجود در `.git/rozhome-admin-backup-TIMESTAMP` بکاپ می‌گیرد؛ تغییرات فایل‌های هدف در بکاپ می‌مانند.

## ساخت اکانت مدیر
```cmd
php artisan optimize:clear
php artisan store:admin:create admin@example.com --name="مدیر رزهوم"
```
به‌جای `admin@example.com` ایمیل خودت را وارد کن. فرمان دو بار رمز را به‌صورت مخفی می‌پرسد؛ رمز باید حداقل ۱۲ کاراکتر باشد.

## ورود
- صفحه ورود: `http://127.0.0.1:8000/login`
- پنل مدیریت: `http://127.0.0.1:8000/admin`

با همان ایمیل و رمزی که هنگام ساخت اکانت تعیین کردی وارد شو.

## بررسی
```cmd
php artisan optimize:clear
php artisan route:list --path=admin
php artisan store:admin:create --help
```
سپس تست کن:
1. مدیر پس از ورود بتواند `/admin` را باز کند.
2. کاربر عادی پس از ورود با پاسخ 403 از `/admin` منع شود.
3. لینک خروج و ورود مجدد کار کند.

## نکته مهم
- این بسته هنوز روی دیتابیس و محیط محلی تو اجرا نشده؛ تست واقعی Laravel را باید بعد از نصب انجام بدهیم.
- هیچ تغییری روی GitHub یا `main` انجام نشده است. ساخت شاخه از اتصال GitHub با خطای دسترسی 403 ممکن نشد؛ شاخه را در مخزن محلی بساز.
