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