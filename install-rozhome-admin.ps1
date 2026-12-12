$ErrorActionPreference = 'Stop'
$ProjectRoot = (Get-Location).Path
$PayloadRoot = Join-Path $PSScriptRoot 'payload'

if (-not (Test-Path (Join-Path $ProjectRoot 'artisan'))) {
    throw 'Run this script from the Laravel project root (artisan file not found).'
}
if (-not (Test-Path $PayloadRoot)) {
    throw 'payload folder not found next to this script.'
}

$branch = (git branch --show-current).Trim()
if ($LASTEXITCODE -ne 0) { throw 'Git branch could not be detected.' }
if ($branch -eq 'main' -or $branch -eq 'master') {
    throw 'Create and switch to a feature branch first. This installer refuses main/master.'
}

$files = @(
    'routes/storefront/admin.php',
    'routes/storefront.php',
    'app/Console/Commands/CreateStoreAdmin.php',
    'bootstrap/app.php'
)
$stamp = Get-Date -Format 'yyyyMMdd-HHmmss'
$backupRoot = Join-Path $ProjectRoot ('.git\rozhome-admin-backup-' + $stamp)

foreach ($relative in $files) {
    $source = Join-Path $PayloadRoot $relative
    if (-not (Test-Path -LiteralPath $source -PathType Leaf)) {
        throw ('Payload file missing: ' + $relative)
    }
}
foreach ($relative in $files) {
    $target = Join-Path $ProjectRoot $relative
    if (Test-Path -LiteralPath $target -PathType Leaf) {
        $backup = Join-Path $backupRoot $relative
        New-Item -ItemType Directory -Path (Split-Path $backup -Parent) -Force | Out-Null
        Copy-Item -LiteralPath $target -Destination $backup -Force
    }
}
foreach ($relative in $files) {
    $source = Join-Path $PayloadRoot $relative
    $target = Join-Path $ProjectRoot $relative
    New-Item -ItemType Directory -Path (Split-Path $target -Parent) -Force | Out-Null
    Copy-Item -LiteralPath $source -Destination $target -Force
}

Write-Host ('Admin access files installed. Backup: ' + $backupRoot) -ForegroundColor Green
Write-Host 'Next: php artisan optimize:clear; php artisan route:list --path=admin' -ForegroundColor Cyan
