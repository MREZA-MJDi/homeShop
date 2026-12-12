$ErrorActionPreference = 'Stop'

function Write-Utf8NoBom([string]$Path, [string]$Content) {
    $encoding = [System.Text.UTF8Encoding]::new($false)
    [System.IO.File]::WriteAllText($Path, $Content, $encoding)
}

function Edit-File([string]$RelativePath, [object[]]$Replacements) {
    $path = Join-Path $script:RepoRoot $RelativePath
    if (-not (Test-Path -LiteralPath $path -PathType Leaf)) {
        throw "فایل پیدا نشد: $RelativePath"
    }

    $content = [System.IO.File]::ReadAllText($path, [System.Text.Encoding]::UTF8).Replace("`r`n", "`n")
    foreach ($item in $Replacements) {
        $oldText = ([string]$item.Old).Replace("`r`n", "`n")
        $newText = ([string]$item.New).Replace("`r`n", "`n")
        if (-not $content.Contains($oldText)) {
            throw "عبارت مورد انتظار در $RelativePath پیدا نشد: $($item.Old)"
        }
        $content = $content.Replace($oldText, $newText)
    }
    Write-Utf8NoBom $path $content
    Write-Host "به‌روزرسانی شد: $RelativePath" -ForegroundColor Green
}

function Replace-BrandInFile([string]$RelativePath) {
    $path = Join-Path $script:RepoRoot $RelativePath
    if (-not (Test-Path -LiteralPath $path -PathType Leaf)) { throw "فایل پیدا نشد: $RelativePath" }
    $content = [System.IO.File]::ReadAllText($path, [System.Text.Encoding]::UTF8)
    $updated = $content.Replace('آوند', 'رزهوم شاپ').Replace('AVAND', 'رزهوم شاپ').Replace('Avand', 'رزهوم شاپ')
    if ($updated -ne $content) {
        Write-Utf8NoBom $path $updated
        Write-Host "نام برند اصلاح شد: $RelativePath" -ForegroundColor Green
    }
}

$script:RepoRoot = (git rev-parse --show-toplevel 2>$null).Trim()
if (-not $script:RepoRoot) { throw 'این فایل را از داخل ریشه مخزن homeShop اجرا کن.' }
Set-Location $script:RepoRoot

$origin = (git remote get-url origin 2>$null).Trim()
if ($origin -notmatch 'github\.com[:/]MREZA-MJDi/homeShop(?:\.git)?$') {
    throw "مخزن فعلی homeShop نیست. origin فعلی: $origin"
}

$dirty = git status --porcelain
if ($dirty) {
    throw 'قبل از اجرا، تغییرات محلی را Commit یا Stash کن؛ اسکریپت برای جلوگیری از تداخل روی درخت کاری تمیز اجرا می‌شود.'
}

$fontPath = Join-Path $script:RepoRoot 'resources/iranyekanx/IRANYekanXVF.woff2'
if (-not (Test-Path -LiteralPath $fontPath)) { throw 'فونت IRANYekanXVF.woff2 در resources/iranyekanx پیدا نشد.' }

$currentBranch = (git branch --show-current).Trim()
$targetBranch = 'feature/rozhome-branding-fa'
if ($currentBranch -eq 'main') {
    $branchExists = (git branch --list $targetBranch).Trim()
    if ($branchExists) { git switch $targetBranch | Out-Null }
    else { git switch -c $targetBranch | Out-Null }
    Write-Host "شاخه کاری: $targetBranch" -ForegroundColor Cyan
}

$backupRoot = Join-Path (Join-Path $script:RepoRoot '.git') ("rozhome-branding-backup-" + (Get-Date -Format 'yyyyMMdd-HHmmss'))
New-Item -ItemType Directory -Path $backupRoot -Force | Out-Null
$filesToBackup = @(
    'resources/css/app.css',
    '.env',
    'resources/css/storefront.css',
    'resources/css/storefront/foundation.css',
    'resources/iranyekanx/font-face.css',
    'resources/iranyekanx/fontface.css',
    'resources/views/layouts/storefront.blade.php',
    'resources/views/storefront/partials/header.blade.php',
    'resources/views/storefront/partials/footer.blade.php',
    'resources/views/storefront/partials/home/hero.blade.php',
    'resources/views/storefront/partials/home/categories.blade.php',
    'resources/views/storefront/partials/home/editorial.blade.php',
    'resources/views/storefront/partials/home/testimonials.blade.php',
    'resources/views/storefront/home/index.blade.php',
    'config/app.php',
    'config/storefront.php',
    '.env.example',
    '.env.storefront.example',
    'database/seeders/StorefrontSeeder.php',
    'database/seeders/StorefrontCatalogSeeder.php',
    'database/seeders/StorefrontHomeSeeder.php',
    'database/seeders/StorefrontContentSeeder.php'
)
foreach ($file in $filesToBackup) {
    $source = Join-Path $script:RepoRoot $file
    if (Test-Path -LiteralPath $source -PathType Leaf) {
        $target = Join-Path $backupRoot $file
        New-Item -ItemType Directory -Path (Split-Path $target -Parent) -Force | Out-Null
        Copy-Item -LiteralPath $source -Destination $target -Force
    }
}
Write-Host "نسخه پشتیبان داخل $backupRoot ساخته شد." -ForegroundColor DarkGray

# 1) Load the provided variable font once in both Vite entry points.
$variableFontCss = @'
/**
 * IRANYekanX Pro v4.0 — existing project font.
 * Copyright: Commercial/Proprietary — fontiran.com
 * License: VM6VH9
 * Variable font file remains in resources/iranyekanx and is bundled by Vite.
 */
@font-face {
    font-family: 'IRANYekanX';
    src: url('IRANYekanXVF.woff2') format('woff2');
    font-style: normal;
    font-weight: 100 1000;
    font-display: swap;
}
'@
Write-Utf8NoBom (Join-Path $script:RepoRoot 'resources/iranyekanx/font-face.css') $variableFontCss
Write-Utf8NoBom (Join-Path $script:RepoRoot 'resources/iranyekanx/fontface.css') $variableFontCss

Edit-File 'resources/css/storefront.css' @(
    @{ Old = '/* Avand storefront — main Vite entry. Keep page styles isolated by domain. */'; New = "/* رزهوم شاپ — ورودی اصلی سبک‌های فروشگاه؛ هر بخش در فایل مستقل نگهداری می‌شود. */`n@import '../iranyekanx/font-face.css';" }
)
Edit-File 'resources/css/app.css' @(
    @{ Old = "@import 'tailwindcss';"; New = "@import '../iranyekanx/font-face.css';`n@import 'tailwindcss';" },
    @{ Old = "--font-sans: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji',`n        'Segoe UI Symbol', 'Noto Color Emoji';"; New = "--font-sans: 'IRANYekanX', Tahoma, Arial, sans-serif;" }
)
Edit-File 'resources/css/storefront/foundation.css' @(
    @{ Old = 'button, input { font: inherit; }'; New = 'button, input, select, textarea { font: inherit; font-synthesis: none; }' }
)

# 2) Centralize the brand identity and Persian defaults.
Edit-File 'config/storefront.php' @(
    @{ Old = "return [`n    'popular_searches'"; New = "return [`n    'brand' => [`n        'name' => env('STOREFRONT_BRAND_NAME', 'رزهوم شاپ'),`n        'tagline' => env('STOREFRONT_BRAND_TAGLINE', 'خانه‌ای برای زندگی بهتر'),`n        'description' => env('STOREFRONT_BRAND_DESCRIPTION', 'رزهوم شاپ؛ فروشگاه لوازم خانه و آشپزخانه با انتخاب‌هایی کاربردی، خوش‌ساخت و ماندگار.'),`n    ],`n    'popular_searches'" }
)
Edit-File 'config/app.php' @(
    @{ Old = "'name' => env('APP_NAME', 'Laravel'),"; New = "'name' => env('APP_NAME', 'رزهوم شاپ')," },
    @{ Old = "'timezone' => 'UTC',"; New = "'timezone' => env('APP_TIMEZONE', 'Asia/Tehran')," },
    @{ Old = "'locale' => env('APP_LOCALE', 'en'),"; New = "'locale' => env('APP_LOCALE', 'fa')," },
    @{ Old = "'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),"; New = "'fallback_locale' => env('APP_FALLBACK_LOCALE', 'fa')," },
    @{ Old = "'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),"; New = "'faker_locale' => env('APP_FAKER_LOCALE', 'fa_IR')," }
)
Edit-File '.env.example' @(
    @{ Old = 'APP_NAME=Laravel'; New = 'APP_NAME="رزهوم شاپ"' },
    @{ Old = 'APP_URL=http://localhost'; New = 'APP_URL=http://127.0.0.1' },
    @{ Old = 'APP_LOCALE=en'; New = 'APP_LOCALE=fa' },
    @{ Old = 'APP_FALLBACK_LOCALE=en'; New = 'APP_FALLBACK_LOCALE=fa' },
    @{ Old = 'APP_FAKER_LOCALE=en_US'; New = 'APP_FAKER_LOCALE=fa_IR' }
)
$envExamplePath = Join-Path $script:RepoRoot '.env.example'
$envExample = [System.IO.File]::ReadAllText($envExamplePath, [System.Text.Encoding]::UTF8)
if ($envExample -notmatch '(?m)^APP_TIMEZONE=') {
    $envExample = $envExample.Replace('APP_URL=http://127.0.0.1', "APP_URL=http://127.0.0.1`nAPP_TIMEZONE=Asia/Tehran")
}
if ($envExample -notmatch '(?m)^STOREFRONT_BRAND_NAME=') {
    $envExample += [Environment]::NewLine + 'STOREFRONT_BRAND_NAME="رزهوم شاپ"' + [Environment]::NewLine
}
Write-Utf8NoBom $envExamplePath $envExample

Edit-File '.env.storefront.example' @(
    @{ Old = '# فروشگاه آوند - همه مبالغ به تومان هستند.'; New = '# فروشگاه رزهوم شاپ — همه مبالغ به تومان هستند.' }
)
$storeEnvPath = Join-Path $script:RepoRoot '.env.storefront.example'
$storeEnv = [System.IO.File]::ReadAllText($storeEnvPath, [System.Text.Encoding]::UTF8)
if ($storeEnv -notmatch '(?m)^STOREFRONT_BRAND_NAME=') {
    $storeEnv = $storeEnv.Replace('# فروشگاه رزهوم شاپ — همه مبالغ به تومان هستند.', ('# فروشگاه رزهوم شاپ — همه مبالغ به تومان هستند.' + [Environment]::NewLine + 'STOREFRONT_BRAND_NAME="رزهوم شاپ"' + [Environment]::NewLine + 'STOREFRONT_BRAND_TAGLINE="خانه‌ای برای زندگی بهتر"'))
}
Write-Utf8NoBom $storeEnvPath $storeEnv

# Update an existing local .env without touching database, mail, app key or APP_URL.
$localEnvPath = Join-Path $script:RepoRoot '.env'
if (Test-Path -LiteralPath $localEnvPath -PathType Leaf) {
    $localEnv = [System.IO.File]::ReadAllText($localEnvPath, [System.Text.Encoding]::UTF8)
    foreach ($pair in @(
        @{ Pattern = '(?m)^APP_NAME=.*$'; Value = 'APP_NAME="رزهوم شاپ"' },
        @{ Pattern = '(?m)^APP_LOCALE=.*$'; Value = 'APP_LOCALE=fa' },
        @{ Pattern = '(?m)^APP_FALLBACK_LOCALE=.*$'; Value = 'APP_FALLBACK_LOCALE=fa' },
        @{ Pattern = '(?m)^APP_FAKER_LOCALE=.*$'; Value = 'APP_FAKER_LOCALE=fa_IR' },
        @{ Pattern = '(?m)^APP_TIMEZONE=.*$'; Value = 'APP_TIMEZONE=Asia/Tehran' },
        @{ Pattern = '(?m)^STOREFRONT_BRAND_NAME=.*$'; Value = 'STOREFRONT_BRAND_NAME="رزهوم شاپ"' }
    )) {
        if ([regex]::IsMatch($localEnv, $pair.Pattern)) { $localEnv = [regex]::Replace($localEnv, $pair.Pattern, $pair.Value) }
        elseif ($pair.Pattern -match 'APP_TIMEZONE') { $localEnv += "`nAPP_TIMEZONE=Asia/Tehran`n" }
    }
    if ($localEnv -notmatch '(?m)^STOREFRONT_BRAND_NAME=') { $localEnv += [Environment]::NewLine + 'STOREFRONT_BRAND_NAME="رزهوم شاپ"' + [Environment]::NewLine }
    Write-Utf8NoBom $localEnvPath $localEnv
    Write-Host 'تنظیمات برند و زبان در .env محلی به‌روزرسانی شد؛ تنظیمات اتصال دیتابیس دست‌نخورده ماند.' -ForegroundColor Green
}

# 3) SEO defaults, canonical URL and Persian Open Graph metadata.
$oldLayoutSeo = @'
<title>@yield('title', 'آوند | خانه‌ای برای زندگی بهتر')</title>
    <meta name="description" content="@yield('meta_description', 'فروشگاه لوازم خانه و آشپزخانه آوند؛ انتخاب‌های کاربردی و خوش‌ساخت برای خانه.')">
    @stack('meta')
'@
$newLayoutSeo = @'
<title>@yield('title', config('storefront.brand.name') . ' | فروشگاه لوازم خانه و آشپزخانه')</title>
    <meta name="description" content="@yield('meta_description', config('storefront.brand.description'))">
    <meta name="robots" content="@yield('meta_robots', 'index,follow')">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:site_name" content="{{ config('storefront.brand.name') }}">
    <meta property="og:title" content="@yield('title', config('storefront.brand.name') . ' | فروشگاه لوازم خانه و آشپزخانه')">
    <meta property="og:description" content="@yield('meta_description', config('storefront.brand.description'))">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
    @stack('meta')
'@
Edit-File 'resources/views/layouts/storefront.blade.php' @(
    @{ Old = $oldLayoutSeo; New = $newLayoutSeo }
)

# 4) Replace visible brand references in shared shell and homepage.
Replace-BrandInFile 'resources/views/storefront/partials/header.blade.php'
Replace-BrandInFile 'resources/views/storefront/partials/footer.blade.php'
Replace-BrandInFile 'resources/views/storefront/partials/home/categories.blade.php'
Replace-BrandInFile 'resources/views/storefront/partials/home/editorial.blade.php'
Replace-BrandInFile 'resources/views/storefront/partials/home/testimonials.blade.php'
Replace-BrandInFile 'resources/views/storefront/home/index.blade.php'

Edit-File 'resources/views/storefront/partials/header.blade.php' @(
    @{ Old = "config('app.store_name', 'رزهوم شاپ')"; New = "config('storefront.brand.name', 'رزهوم شاپ')" },
    @{ Old = '<small>خانه‌ای برای زندگی بهتر</small>'; New = '<small>{{ config(''storefront.brand.tagline'', ''خانه‌ای برای زندگی بهتر'') }}</small>' }
)
Edit-File 'resources/views/storefront/partials/footer.blade.php' @(
    @{ Old = "config('app.store_name', 'رزهوم شاپ')"; New = "config('storefront.brand.name', 'رزهوم شاپ')" },
    @{ Old = '<small>خانه‌ای برای زندگی بهتر</small>'; New = '<small>{{ config(''storefront.brand.tagline'', ''خانه‌ای برای زندگی بهتر'') }}</small>' },
    @{ Old = '<h3 class="av-footer-title">ارتباط با رزهوم شاپ</h3>'; New = '<h3 class="av-footer-title">ارتباط با {{ config(''storefront.brand.name'', ''رزهوم شاپ'') }}</h3>' }
)
Edit-File 'resources/views/storefront/partials/home/hero.blade.php' @(
    @{ Old = '<strong>AVAND</strong><span>CURATED FOR HOME</span><small>انتخاب‌های ماندگار</small>'; New = '<strong>رزهوم</strong><span>انتخاب‌شده برای خانه</span><small>زیبایی و کارایی در خانه</small>' }
)
Edit-File 'resources/views/storefront/home/index.blade.php' @(
    @{ Old = "@section('title', 'رزهوم شاپ | خانه‌ای برای انتخاب‌های بهتر')"; New = "@section('title', 'رزهوم شاپ | فروشگاه لوازم خانه و آشپزخانه')" },
    @{ Old = "@section('meta_description', 'فروشگاه لوازم خانه و آشپزخانه رزهوم شاپ؛ انتخاب‌های کاربردی و خوش‌ساخت برای خانه.')"; New = "@section('meta_description', 'رزهوم شاپ؛ خرید آنلاین لوازم خانه و آشپزخانه، ظروف، لوازم برقی و ابزارهای کاربردی با اطلاعات شفاف و انتخابی آسان.')" }
)

# 5) Align new seed data with the new brand; the refresh seeder below upgrades already-seeded copy.
Replace-BrandInFile 'database/seeders/StorefrontCatalogSeeder.php'
Edit-File 'database/seeders/StorefrontCatalogSeeder.php' @(
    @{ Old = "'name' => 'رزهوم شاپ سلکت'"; New = "'name' => 'رزهوم شاپ'" },
    @{ Old = 'ست زمین‌شوی چرخشی رزهوم شاپ'; New = 'ست زمین‌شوی چرخشی' }
)
Replace-BrandInFile 'database/seeders/StorefrontHomeSeeder.php'
Replace-BrandInFile 'database/seeders/StorefrontContentSeeder.php'

$newSeeder = @'
<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\Product;
use App\Models\StorePage;
use App\Models\StorefrontSection;
use App\Models\StorefrontTestimonial;
use Illuminate\Database\Seeder;

/** Safely refreshes only legacy brand mentions; other user-edited content is preserved. */
class StorefrontBrandingSeeder extends Seeder
{
    private const OLD_BRAND = 'آوند';
    private const NEW_BRAND = 'رزهوم شاپ';

    public function run(): void
    {
        $this->replaceFields(Brand::class, ['name', 'description']);
        $this->replaceFields(Product::class, ['name', 'short_description', 'description_html', 'highlights', 'variants', 'specifications']);
        $this->replaceFields(StorefrontSection::class, ['eyebrow', 'title', 'description', 'content']);
        $this->replaceFields(StorefrontTestimonial::class, ['customer_label', 'body']);
        $this->replaceFields(BlogPost::class, ['title', 'excerpt', 'body_html']);
        $this->replaceFields(StorePage::class, ['title', 'excerpt', 'body_html']);

    }

    private function replaceFields(string $modelClass, array $fields): void
    {
        foreach ($modelClass::query()->get() as $record) {
            $changed = false;

            foreach ($fields as $field) {
                $current = $record->getAttribute($field);
                if ($record instanceof Brand && $field === 'name' && $current === 'آوند سلکت') {
                    $updated = self::NEW_BRAND;
                } else {
                    $updated = $this->replaceValue($current);
                }

                if ($updated !== $current) {
                    $record->setAttribute($field, $updated);
                    $changed = true;
                }
            }

            if ($changed) {
                $record->save();
            }
        }
    }

    private function replaceValue(mixed $value): mixed
    {
        if (is_string($value)) {
            return str_replace(self::OLD_BRAND, self::NEW_BRAND, $value);
        }

        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = $this->replaceValue($item);
            }
        }

        return $value;
    }
}
'@
Write-Utf8NoBom (Join-Path $script:RepoRoot 'database/seeders/StorefrontBrandingSeeder.php') $newSeeder

Edit-File 'database/seeders/StorefrontSeeder.php' @(
    @{ Old = '/** Orchestrates the idempotent Avand demo data domains. */'; New = '/** داده‌های نمایشی فروشگاه رزهوم شاپ را به‌صورت بخش‌بندی‌شده و امن آماده می‌کند. */' },
    @{ Old = '            StorefrontCommerceSeeder::class,'; New = '            StorefrontCommerceSeeder::class,' + "`n            StorefrontBrandingSeeder::class," }
)

# 6) Small built-in Persian translations for framework-generated form/auth feedback.
$langDirectory = Join-Path $script:RepoRoot 'lang/fa'
New-Item -ItemType Directory -Path $langDirectory -Force | Out-Null
Write-Utf8NoBom (Join-Path $langDirectory 'auth.php') @'
<?php

return [
    'failed' => 'اطلاعات ورود با حسابی در سامانه مطابقت ندارد.',
    'password' => 'رمز عبور واردشده صحیح نیست.',
    'throttle' => 'تعداد تلاش‌های ورود بیش از حد مجاز است. لطفاً :seconds ثانیه دیگر دوباره تلاش کنید.',
];
'@
Write-Utf8NoBom (Join-Path $langDirectory 'pagination.php') @'
<?php

return [
    'previous' => 'قبلی',
    'next' => 'بعدی',
];
'@
Write-Utf8NoBom (Join-Path $langDirectory 'passwords.php') @'
<?php

return [
    'reset' => 'رمز عبور شما با موفقیت بازنشانی شد.',
    'sent' => 'پیوند بازنشانی رمز عبور برای شما ارسال شد.',
    'throttled' => 'لطفاً پیش از تلاش دوباره کمی صبر کنید.',
    'token' => 'پیوند بازنشانی رمز عبور معتبر نیست.',
    'user' => 'کاربری با این نشانی ایمیل پیدا نشد.',
];
'@
Write-Utf8NoBom (Join-Path $langDirectory 'validation.php') @'
<?php

return [
    'accepted' => 'پذیرفتن فیلد :attribute الزامی است.',
    'boolean' => 'فیلد :attribute باید درست یا نادرست باشد.',
    'confirmed' => 'تأیید فیلد :attribute با مقدار آن مطابقت ندارد.',
    'email' => 'فیلد :attribute باید یک نشانی ایمیل معتبر باشد.',
    'exists' => 'مقدار انتخاب‌شده برای :attribute معتبر نیست.',
    'image' => 'فیلد :attribute باید تصویر باشد.',
    'in' => 'مقدار انتخاب‌شده برای :attribute معتبر نیست.',
    'integer' => 'فیلد :attribute باید عدد صحیح باشد.',
    'max' => [
        'numeric' => 'مقدار :attribute نباید بیشتر از :max باشد.',
        'file' => 'حجم فایل :attribute نباید بیشتر از :max کیلوبایت باشد.',
        'string' => 'تعداد نویسه‌های :attribute نباید بیشتر از :max باشد.',
        'array' => 'تعداد موارد :attribute نباید بیشتر از :max باشد.',
    ],
    'min' => [
        'numeric' => 'مقدار :attribute نباید کمتر از :min باشد.',
        'file' => 'حجم فایل :attribute نباید کمتر از :min کیلوبایت باشد.',
        'string' => 'تعداد نویسه‌های :attribute باید دست‌کم :min باشد.',
        'array' => 'تعداد موارد :attribute باید دست‌کم :min باشد.',
    ],
    'numeric' => 'فیلد :attribute باید عددی باشد.',
    'required' => 'تکمیل فیلد :attribute الزامی است.',
    'string' => 'فیلد :attribute باید متن باشد.',
    'unique' => 'مقدار واردشده برای :attribute قبلاً ثبت شده است.',
    'url' => 'نشانی واردشده برای :attribute معتبر نیست.',
    'attributes' => [
        'name' => 'نام', 'email' => 'ایمیل', 'phone' => 'شماره همراه',
        'password' => 'رمز عبور', 'address' => 'نشانی', 'postal_code' => 'کد پستی',
        'quantity' => 'تعداد', 'price' => 'قیمت', 'title' => 'عنوان', 'body' => 'متن',
        'province' => 'استان', 'city' => 'شهر',
    ],
];
'@

Write-Host ''
Write-Host 'برندینگ رزهوم شاپ و بارگذاری سراسری ایران‌یکان آماده شد.' -ForegroundColor Green
Write-Host 'اکنون بررسی کن:' -ForegroundColor Cyan
Write-Host '  git diff --check'
Write-Host '  npm run build'
Write-Host '  php artisan optimize:clear'
Write-Host '  php artisan db:seed'
Write-Host 'سپس تغییرات را بازبینی و در شاخه کاری Push کن:' -ForegroundColor Cyan
Write-Host '  git status'
Write-Host '  git add .'
Write-Host '  git commit -m "feat(branding): rebrand storefront to Rozhome Shop and load IRANYekanX"'
Write-Host '  git push -u origin feature/rozhome-branding-fa'
