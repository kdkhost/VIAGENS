$ErrorActionPreference = "Continue"
$Root = Split-Path -Parent $PSScriptRoot

Set-Location "$Root\backend"
php -v
composer audit
php artisan route:list
php artisan view:cache
php artisan view:clear
$TestingDir = Join-Path (Get-Location) "storage\framework\testing"
New-Item -ItemType Directory -Force -Path $TestingDir | Out-Null
$Sqlite = Join-Path $TestingDir ("audit-" + (Get-Date -Format "yyyyMMdd-HHmmss") + ".sqlite")
New-Item -ItemType File -Path $Sqlite -Force | Out-Null
$env:APP_ENV = "testing"
$env:DB_CONNECTION = "sqlite"
$env:DB_DATABASE = $Sqlite
$env:CACHE_STORE = "array"
$env:SESSION_DRIVER = "array"
$env:QUEUE_CONNECTION = "sync"
try {
    php artisan migrate --seed --force
    php artisan test
} finally {
    if ($Sqlite -like (Join-Path $TestingDir "audit-*.sqlite")) {
        Remove-Item -LiteralPath $Sqlite -Force -ErrorAction SilentlyContinue
    }
}
npm audit
npm run build

Set-Location "$Root\frontend"
npm audit
npm run build

Write-Host "Auditoria finalizada. Revise avisos acima."
